<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Administrador', 'password' => 'password'],
        );

        $categories = [];
        foreach ([
            ['Sedán', 'Autos de pasajeros de cuatro puertas'],
            ['SUV', 'Vehículos utilitarios deportivos'],
            ['Camioneta', 'Pick-ups y utilitarios de carga'],
            ['Motocicleta', 'Vehículos de dos ruedas'],
        ] as [$name, $desc]) {
            $categories[$name] = Category::firstOrCreate(['name' => $name], ['description' => $desc]);
        }

        if (Vehicle::count() === 0) {
            $samples = [
                ['Toyota', 'Corolla', 2022, 'AB123CD', 'Sedán', 'Blanco', 25000, 'available'],
                ['Ford', 'Ranger', 2021, 'AC456EF', 'Camioneta', 'Gris', 38000, 'available'],
                ['Volkswagen', 'Tiguan', 2023, 'AD789GH', 'SUV', 'Negro', 42000, 'maintenance'],
                ['Honda', 'CB500', 2020, 'AE012IJ', 'Motocicleta', 'Rojo', 8000, 'sold'],
                ['Chevrolet', 'Onix', 2022, 'AF345KL', 'Sedán', 'Azul', 19000, 'available'],
            ];
            foreach ($samples as [$brand, $model, $year, $plate, $cat, $color, $price, $status]) {
                Vehicle::create([
                    'category_id' => $categories[$cat]->id,
                    'brand' => $brand, 'model' => $model, 'year' => $year,
                    'license_plate' => $plate, 'color' => $color,
                    'price' => $price, 'status' => $status,
                ]);
            }
        }
    }
}
