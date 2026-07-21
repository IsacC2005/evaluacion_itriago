/*
|--------------------------------------------------------------------------
| Routes file
|--------------------------------------------------------------------------
*/

import router from '@adonisjs/core/services/router'
import { middleware } from '#start/kernel'

const AuthController = () => import('#controllers/auth_controller')
const VehiclesController = () => import('#controllers/vehicles_controller')
const CategoriesController = () => import('#controllers/categories_controller')

router.get('/login', [AuthController, 'showLogin']).as('login').use(middleware.guest())
router.post('/login', [AuthController, 'login']).use(middleware.guest())
router.post('/logout', [AuthController, 'logout']).as('logout')

router
  .group(() => {
    router.get('/', ({ response }) => response.redirect().toRoute('vehicles.index'))

    // Vehículos
    router.get('/vehiculos', [VehiclesController, 'index']).as('vehicles.index')
    router.get('/vehiculos/exportar', [VehiclesController, 'exportPdf']).as('vehicles.pdf')
    router.get('/vehiculos/nuevo', [VehiclesController, 'create']).as('vehicles.create')
    router.post('/vehiculos', [VehiclesController, 'store']).as('vehicles.store')
    router.get('/vehiculos/:id/editar', [VehiclesController, 'edit']).as('vehicles.edit')
    router.post('/vehiculos/:id', [VehiclesController, 'update']).as('vehicles.update')
    router.post('/vehiculos/:id/eliminar', [VehiclesController, 'destroy']).as('vehicles.destroy')

    // Categorías
    router.get('/categorias', [CategoriesController, 'index']).as('categories.index')
    router.get('/categorias/nueva', [CategoriesController, 'create']).as('categories.create')
    router.post('/categorias', [CategoriesController, 'store']).as('categories.store')
    router.get('/categorias/:id/editar', [CategoriesController, 'edit']).as('categories.edit')
    router.post('/categorias/:id', [CategoriesController, 'update']).as('categories.update')
    router.post('/categorias/:id/eliminar', [CategoriesController, 'destroy']).as('categories.destroy')
  })
  .use([
    middleware.auth(),
    async (ctx, next) => {
      ctx.view.share({ currentUser: ctx.auth.user })
      return next()
    },
  ])
