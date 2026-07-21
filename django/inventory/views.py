from django.contrib import messages
from django.contrib.auth.decorators import login_required
from django.db.models import Q
from django.http import HttpResponse
from django.shortcuts import get_object_or_404, redirect, render

from .forms import CategoryForm, VehicleFilterForm, VehicleForm
from .models import Category, Vehicle
from .pdf import build_vehicles_pdf


def _filtered_vehicles(request):
    """Aplica los filtros del querystring y devuelve (queryset, form)."""
    form = VehicleFilterForm(request.GET or None)
    qs = Vehicle.objects.select_related('category').all()
    if form.is_valid():
        cd = form.cleaned_data
        if cd.get('search'):
            term = cd['search']
            qs = qs.filter(
                Q(brand__icontains=term)
                | Q(model__icontains=term)
                | Q(license_plate__icontains=term)
            )
        if cd.get('category'):
            qs = qs.filter(category=cd['category'])
        if cd.get('status'):
            qs = qs.filter(status=cd['status'])
        if cd.get('year_min'):
            qs = qs.filter(year__gte=cd['year_min'])
        if cd.get('year_max'):
            qs = qs.filter(year__lte=cd['year_max'])
    return qs, form


# ---------- Vehículos ----------

@login_required
def vehicle_list(request):
    vehicles, form = _filtered_vehicles(request)
    return render(request, 'inventory/vehicle_list.html', {
        'vehicles': vehicles,
        'filter_form': form,
    })


@login_required
def vehicle_create(request):
    form = VehicleForm(request.POST or None)
    if request.method == 'POST' and form.is_valid():
        form.save()
        messages.success(request, 'Vehículo registrado correctamente.')
        return redirect('vehicle_list')
    return render(request, 'inventory/vehicle_form.html', {'form': form, 'is_edit': False})


@login_required
def vehicle_edit(request, pk):
    vehicle = get_object_or_404(Vehicle, pk=pk)
    form = VehicleForm(request.POST or None, instance=vehicle)
    if request.method == 'POST' and form.is_valid():
        form.save()
        messages.success(request, 'Vehículo actualizado.')
        return redirect('vehicle_list')
    return render(request, 'inventory/vehicle_form.html', {'form': form, 'is_edit': True})


@login_required
def vehicle_delete(request, pk):
    vehicle = get_object_or_404(Vehicle, pk=pk)
    if request.method == 'POST':
        vehicle.delete()
        messages.success(request, 'Vehículo eliminado.')
        return redirect('vehicle_list')
    return render(request, 'inventory/confirm_delete.html', {
        'object': vehicle, 'kind': 'vehículo', 'cancel_url': 'vehicle_list',
    })


@login_required
def vehicle_export_pdf(request):
    vehicles, _ = _filtered_vehicles(request)
    pdf = build_vehicles_pdf(vehicles)
    response = HttpResponse(pdf, content_type='application/pdf')
    response['Content-Disposition'] = 'attachment; filename="vehiculos.pdf"'
    return response


# ---------- Categorías ----------

@login_required
def category_list(request):
    return render(request, 'inventory/category_list.html', {
        'categories': Category.objects.all(),
    })


@login_required
def category_create(request):
    form = CategoryForm(request.POST or None)
    if request.method == 'POST' and form.is_valid():
        form.save()
        messages.success(request, 'Categoría creada.')
        return redirect('category_list')
    return render(request, 'inventory/category_form.html', {'form': form, 'is_edit': False})


@login_required
def category_edit(request, pk):
    category = get_object_or_404(Category, pk=pk)
    form = CategoryForm(request.POST or None, instance=category)
    if request.method == 'POST' and form.is_valid():
        form.save()
        messages.success(request, 'Categoría actualizada.')
        return redirect('category_list')
    return render(request, 'inventory/category_form.html', {'form': form, 'is_edit': True})


@login_required
def category_delete(request, pk):
    category = get_object_or_404(Category, pk=pk)
    if request.method == 'POST':
        if category.vehicles.exists():
            messages.error(request, 'No se puede eliminar: tiene vehículos asociados.')
        else:
            category.delete()
            messages.success(request, 'Categoría eliminada.')
        return redirect('category_list')
    return render(request, 'inventory/confirm_delete.html', {
        'object': category, 'kind': 'categoría', 'cancel_url': 'category_list',
    })
