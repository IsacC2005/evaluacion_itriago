from django.contrib import admin

from .models import Category, Vehicle


@admin.register(Category)
class CategoryAdmin(admin.ModelAdmin):
    list_display = ['name', 'created_at']
    search_fields = ['name']


@admin.register(Vehicle)
class VehicleAdmin(admin.ModelAdmin):
    list_display = ['brand', 'model', 'year', 'license_plate', 'category', 'status', 'price']
    list_filter = ['status', 'category', 'year']
    search_fields = ['brand', 'model', 'license_plate']
