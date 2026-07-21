from django.db import models


class Category(models.Model):
    name = models.CharField('Nombre', max_length=120, unique=True)
    description = models.TextField('Descripción', blank=True)
    created_at = models.DateTimeField(auto_now_add=True)

    class Meta:
        verbose_name = 'Categoría'
        verbose_name_plural = 'Categorías'
        ordering = ['name']

    def __str__(self):
        return self.name


class Vehicle(models.Model):
    class Status(models.TextChoices):
        AVAILABLE = 'available', 'Disponible'
        MAINTENANCE = 'maintenance', 'En mantenimiento'
        SOLD = 'sold', 'Vendido'

    category = models.ForeignKey(
        Category, on_delete=models.PROTECT, related_name='vehicles',
        verbose_name='Categoría',
    )
    brand = models.CharField('Marca', max_length=80)
    model = models.CharField('Modelo', max_length=80)
    year = models.PositiveIntegerField('Año')
    license_plate = models.CharField('Patente', max_length=20, unique=True)
    color = models.CharField('Color', max_length=40, blank=True)
    price = models.DecimalField('Precio', max_digits=12, decimal_places=2, default=0)
    status = models.CharField(
        'Estado', max_length=20, choices=Status.choices, default=Status.AVAILABLE,
    )
    created_at = models.DateTimeField(auto_now_add=True)

    class Meta:
        verbose_name = 'Vehículo'
        verbose_name_plural = 'Vehículos'
        ordering = ['-created_at']

    def __str__(self):
        return f'{self.brand} {self.model} ({self.license_plate})'
