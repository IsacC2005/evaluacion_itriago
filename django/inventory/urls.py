from django.contrib.auth import views as auth_views
from django.urls import path

from . import views

urlpatterns = [
    path('', views.vehicle_list, name='vehicle_list'),
    path('login/', auth_views.LoginView.as_view(
        template_name='inventory/login.html', redirect_authenticated_user=True,
    ), name='login'),
    path('logout/', auth_views.LogoutView.as_view(), name='logout'),

    # Vehículos
    path('vehiculos/', views.vehicle_list, name='vehicle_list'),
    path('vehiculos/nuevo/', views.vehicle_create, name='vehicle_create'),
    path('vehiculos/<int:pk>/editar/', views.vehicle_edit, name='vehicle_edit'),
    path('vehiculos/<int:pk>/eliminar/', views.vehicle_delete, name='vehicle_delete'),
    path('vehiculos/exportar.pdf', views.vehicle_export_pdf, name='vehicle_export_pdf'),

    # Categorías
    path('categorias/', views.category_list, name='category_list'),
    path('categorias/nueva/', views.category_create, name='category_create'),
    path('categorias/<int:pk>/editar/', views.category_edit, name='category_edit'),
    path('categorias/<int:pk>/eliminar/', views.category_delete, name='category_delete'),
]
