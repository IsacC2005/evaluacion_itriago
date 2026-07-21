# Inventario de Vehículos — 3 implementaciones

Misma aplicación de inventario construida en **tres stacks distintos**. Cada una vive en
su propio directorio, con su `docker-compose.yml`, su `Dockerfile` y su `Makefile`.

| Stack | Directorio | Puerto | UI |
|-------|-----------|--------|-----|
| **Django** (Python) | [`django/`](./django) | http://localhost:8000 | Sidebar oscuro, acento verde esmeralda |
| **Laravel** (PHP) | [`laravel/`](./laravel) | http://localhost:8001 | Navbar superior, tema índigo claro |
| **AdonisJS** (Node/TS) | [`adonis/`](./adonis) | http://localhost:3333 | Pestañas tipo píldora, tema ámbar cálido |

## Funcionalidad (idéntica en las tres)

- **Login** con usuario por defecto: `admin@admin.com` / `password`
- **Categorías de vehículos**: alta, edición, borrado (protegido si tiene vehículos)
- **Vehículos**: alta, edición, borrado
- **Filtros** combinables: búsqueda (marca/modelo/patente), categoría, estado y rango de año
- **Exportar a PDF** el listado filtrado
- Base de datos **PostgreSQL** (una por app, dentro de su propio compose)

## Cómo levantar cualquiera

Cada app se levanta igual, parada sobre su carpeta:

```bash
cd django   # o laravel, o adonis
make up      # build + arranque; corre migraciones y siembra datos
```

Otros comandos disponibles en cada `Makefile`:

```bash
make logs      # ver logs en vivo
make down      # detener y eliminar contenedores
make restart   # reiniciar la app
make seed      # recargar admin + datos de ejemplo
make shell     # abrir una shell en el contenedor
```

> Las tres pueden correr a la vez: usan puertos distintos y cada una tiene su
> propia base de datos aislada. Si un puerto está ocupado, se puede cambiar:
> `APP_PORT=9000 make up`.

## Modelo de datos

- **Category**: `name`, `description`
- **Vehicle**: `category` (FK), `brand`, `model`, `year`, `license_plate`,
  `color`, `price`, `status` (`available` / `maintenance` / `sold`)
