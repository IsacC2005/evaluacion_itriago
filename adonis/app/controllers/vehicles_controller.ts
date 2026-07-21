import type { HttpContext } from '@adonisjs/core/http'
import Vehicle, { VEHICLE_STATUSES } from '#models/vehicle'
import Category from '#models/category'
import { buildVehiclesPdf } from '#services/vehicle_pdf'

export default class VehiclesController {
  /** Aplica los filtros del querystring y devuelve el query builder. */
  private filtered(request: HttpContext['request']) {
    const { search, category, status, year_min, year_max } = request.qs()
    const query = Vehicle.query().preload('category').orderBy('created_at', 'desc')

    if (search) {
      query.where((q) => {
        q.whereILike('brand', `%${search}%`)
          .orWhereILike('model', `%${search}%`)
          .orWhereILike('license_plate', `%${search}%`)
      })
    }
    if (category) query.where('category_id', category)
    if (status) query.where('status', status)
    if (year_min) query.where('year', '>=', year_min)
    if (year_max) query.where('year', '<=', year_max)

    return query
  }

  async index({ request, view }: HttpContext) {
    const vehicles = await this.filtered(request)
    const categories = await Category.query().orderBy('name')
    const qs = request.qs() as Record<string, string>
    return view.render('pages/vehicles/index', {
      vehicles,
      categories,
      statuses: VEHICLE_STATUSES,
      filters: qs,
      queryString: new URLSearchParams(qs).toString(),
    })
  }

  async create({ view }: HttpContext) {
    const categories = await Category.query().orderBy('name')
    return view.render('pages/vehicles/form', {
      vehicle: null,
      categories,
      statuses: VEHICLE_STATUSES,
    })
  }

  async store({ request, response, session }: HttpContext) {
    await Vehicle.create(this.payload(request))
    session.flash('success', 'Vehículo registrado.')
    return response.redirect().toRoute('vehicles.index')
  }

  async edit({ params, view }: HttpContext) {
    const vehicle = await Vehicle.findOrFail(params.id)
    const categories = await Category.query().orderBy('name')
    return view.render('pages/vehicles/form', {
      vehicle,
      categories,
      statuses: VEHICLE_STATUSES,
    })
  }

  async update({ params, request, response, session }: HttpContext) {
    const vehicle = await Vehicle.findOrFail(params.id)
    vehicle.merge(this.payload(request))
    await vehicle.save()
    session.flash('success', 'Vehículo actualizado.')
    return response.redirect().toRoute('vehicles.index')
  }

  async destroy({ params, response, session }: HttpContext) {
    const vehicle = await Vehicle.findOrFail(params.id)
    await vehicle.delete()
    session.flash('success', 'Vehículo eliminado.')
    return response.redirect().toRoute('vehicles.index')
  }

  async exportPdf({ request, response }: HttpContext) {
    const vehicles = await this.filtered(request)
    const buffer = await buildVehiclesPdf(vehicles)
    response.header('Content-Type', 'application/pdf')
    response.header('Content-Disposition', 'attachment; filename="vehiculos.pdf"')
    return response.send(buffer)
  }

  private payload(request: HttpContext['request']) {
    const data = request.only([
      'category_id',
      'brand',
      'model',
      'year',
      'license_plate',
      'color',
      'price',
      'status',
    ])
    return {
      categoryId: Number(data.category_id),
      brand: data.brand,
      model: data.model,
      year: Number(data.year),
      licensePlate: data.license_plate,
      color: data.color || null,
      price: Number(data.price),
      status: data.status,
    }
  }
}
