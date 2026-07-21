import type { HttpContext } from '@adonisjs/core/http'
import Category from '#models/category'

export default class CategoriesController {
  async index({ view }: HttpContext) {
    const categories = await Category.query()
      .withCount('vehicles')
      .orderBy('name')
    return view.render('pages/categories/index', { categories })
  }

  async create({ view }: HttpContext) {
    return view.render('pages/categories/form', { category: null })
  }

  async store({ request, response, session }: HttpContext) {
    const { name, description } = request.only(['name', 'description'])
    await Category.create({ name, description: description || null })
    session.flash('success', 'Categoría creada.')
    return response.redirect().toRoute('categories.index')
  }

  async edit({ params, view }: HttpContext) {
    const category = await Category.findOrFail(params.id)
    return view.render('pages/categories/form', { category })
  }

  async update({ params, request, response, session }: HttpContext) {
    const category = await Category.findOrFail(params.id)
    const { name, description } = request.only(['name', 'description'])
    category.merge({ name, description: description || null })
    await category.save()
    session.flash('success', 'Categoría actualizada.')
    return response.redirect().toRoute('categories.index')
  }

  async destroy({ params, response, session }: HttpContext) {
    const category = await Category.findOrFail(params.id)
    await category.loadCount('vehicles')
    if (Number(category.$extras.vehicles_count) > 0) {
      session.flash('error', 'No se puede eliminar: tiene vehículos asociados.')
      return response.redirect().toRoute('categories.index')
    }
    await category.delete()
    session.flash('success', 'Categoría eliminada.')
    return response.redirect().toRoute('categories.index')
  }
}
