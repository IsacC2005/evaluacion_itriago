from django import forms

from .models import Category, Vehicle


class CategoryForm(forms.ModelForm):
    class Meta:
        model = Category
        fields = ['name', 'description']
        widgets = {
            'name': forms.TextInput(attrs={'class': 'input'}),
            'description': forms.Textarea(attrs={'class': 'input', 'rows': 3}),
        }


class VehicleForm(forms.ModelForm):
    class Meta:
        model = Vehicle
        fields = [
            'category', 'brand', 'model', 'year',
            'license_plate', 'color', 'price', 'status',
        ]
        widgets = {
            'category': forms.Select(attrs={'class': 'input'}),
            'brand': forms.TextInput(attrs={'class': 'input'}),
            'model': forms.TextInput(attrs={'class': 'input'}),
            'year': forms.NumberInput(attrs={'class': 'input'}),
            'license_plate': forms.TextInput(attrs={'class': 'input'}),
            'color': forms.TextInput(attrs={'class': 'input'}),
            'price': forms.NumberInput(attrs={'class': 'input', 'step': '0.01'}),
            'status': forms.Select(attrs={'class': 'input'}),
        }


class VehicleFilterForm(forms.Form):
    """Filtros para el listado de vehículos."""
    search = forms.CharField(required=False, label='Buscar',
                             widget=forms.TextInput(attrs={'class': 'input', 'placeholder': 'Marca, modelo o patente'}))
    category = forms.ModelChoiceField(required=False, queryset=Category.objects.all(),
                                      empty_label='Todas', label='Categoría',
                                      widget=forms.Select(attrs={'class': 'input'}))
    status = forms.ChoiceField(required=False, label='Estado',
                               choices=[('', 'Todos')] + list(Vehicle.Status.choices),
                               widget=forms.Select(attrs={'class': 'input'}))
    year_min = forms.IntegerField(required=False, label='Año desde',
                                  widget=forms.NumberInput(attrs={'class': 'input'}))
    year_max = forms.IntegerField(required=False, label='Año hasta',
                                  widget=forms.NumberInput(attrs={'class': 'input'}))
