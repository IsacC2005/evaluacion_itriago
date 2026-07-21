import { BaseSeeder } from '@adonisjs/lucid/seeders'
import User from '#models/user'
import Category from '#models/category'
import Vehicle from '#models/vehicle'

export default class extends BaseSeeder {
  async run() {
    await User.updateOrCreate(
      { email: 'admin@admin.com' },
      { fullName: 'Administrador', email: 'admin@admin.com', password: 'password' }
    )

    const categoriesData = [
      { name: 'Sedán', description: 'Autos de pasajeros de cuatro puertas' },
      { name: 'SUV', description: 'Vehículos utilitarios deportivos' },
      { name: 'Camioneta', description: 'Pick-ups y utilitarios de carga' },
      { name: 'Motocicleta', description: 'Vehículos de dos ruedas' },
    ]

    const categories: Record<string, Category> = {}
    for (const data of categoriesData) {
      categories[data.name] = await Category.updateOrCreate({ name: data.name }, data)
    }

    const count = await Vehicle.query().count('* as total')
    if (Number(count[0].$extras.total) > 0) return

    const samples = [
      ['Toyota', 'Corolla', 2022, 'AB123CD', 'Sedán', 'Blanco', 25000, 'available'],
      ['Ford', 'Ranger', 2021, 'AC456EF', 'Camioneta', 'Gris', 38000, 'available'],
      ['Volkswagen', 'Tiguan', 2023, 'AD789GH', 'SUV', 'Negro', 42000, 'maintenance'],
      ['Honda', 'CB500', 2020, 'AE012IJ', 'Motocicleta', 'Rojo', 8000, 'sold'],
      ['Chevrolet', 'Onix', 2022, 'AF345KL', 'Sedán', 'Azul', 19000, 'available'],
    ] as const

    for (const [brand, model, year, plate, cat, color, price, status] of samples) {
      await Vehicle.create({
        categoryId: categories[cat].id,
        brand,
        model,
        year,
        licensePlate: plate,
        color,
        price,
        status,
      })
    }
  }
}
