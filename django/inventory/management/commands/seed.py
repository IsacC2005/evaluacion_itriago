from django.contrib.auth import get_user_model
from django.core.management.base import BaseCommand

from inventory.models import Category, Vehicle

User = get_user_model()


class Command(BaseCommand):
    help = 'Crea el usuario admin por defecto y datos de ejemplo.'

    def handle(self, *args, **options):
        email = 'admin@admin.com'
        if not User.objects.filter(email__iexact=email).exists():
            User.objects.create_superuser(
                username='admin', email=email, password='password',
            )
            self.stdout.write(self.style.SUCCESS(f'Usuario creado: {email} / password'))
        else:
            self.stdout.write('Usuario admin ya existe, se omite.')

        categories = {}
        for name, desc in [
            ('Sedán', 'Autos de pasajeros de cuatro puertas'),
            ('SUV', 'Vehículos utilitarios deportivos'),
            ('Camioneta', 'Pick-ups y utilitarios de carga'),
            ('Motocicleta', 'Vehículos de dos ruedas'),
        ]:
            cat, _ = Category.objects.get_or_create(name=name, defaults={'description': desc})
            categories[name] = cat

        if not Vehicle.objects.exists():
            samples = [
                ('Toyota', 'Corolla', 2022, 'AB123CD', 'Sedán', 'Blanco', 25000, Vehicle.Status.AVAILABLE),
                ('Ford', 'Ranger', 2021, 'AC456EF', 'Camioneta', 'Gris', 38000, Vehicle.Status.AVAILABLE),
                ('Volkswagen', 'Tiguan', 2023, 'AD789GH', 'SUV', 'Negro', 42000, Vehicle.Status.MAINTENANCE),
                ('Honda', 'CB500', 2020, 'AE012IJ', 'Motocicleta', 'Rojo', 8000, Vehicle.Status.SOLD),
                ('Chevrolet', 'Onix', 2022, 'AF345KL', 'Sedán', 'Azul', 19000, Vehicle.Status.AVAILABLE),
            ]
            for brand, model, year, plate, cat_name, color, price, status in samples:
                Vehicle.objects.create(
                    category=categories[cat_name], brand=brand, model=model, year=year,
                    license_plate=plate, color=color, price=price, status=status,
                )
            self.stdout.write(self.style.SUCCESS('Datos de ejemplo cargados.'))
        else:
            self.stdout.write('Ya existen vehículos, se omite carga de ejemplo.')
