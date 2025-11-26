<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

### Parkline - Sistema de Reserva de Estacionamiento y Registro

**Estatus:** ✅ COMPLETADO Y VERIFICADO

#### Características implementadas:

**CRUD Completo:**
- ✅ **Listar** - Usuarios, Reservas, Estaciones, Combustibles (DataTables + AJAX)
- ✅ **Insertar** - Usuarios, Reservas, Estaciones, Combustibles (Modales + Validación)
- ✅ **Actualizar** - Reservas, Estaciones, Combustibles (Modales + AJAX)
- ✅ **Eliminar** - Reservas, Estaciones, Combustibles (Con confirmación)
- ✅ **Validaciones** - Backend (Controllers) + Frontend (HTML5)
- ✅ **Relaciones Eloquent** - Users→Reservations, Stations→Fuels

**Tecnologías utilizadas:**
- ✅ Laravel 11 (Framework PHP)
- ✅ Bootstrap 5 (CSS Framework)
- ✅ jQuery + DataTables (Tablas interactivas)
- ✅ AJAX/JSON (Comunicación asincrónica)
- ✅ Blade Templates (Vistas dinámicas)
- ✅ Eloquent ORM (Modelo de datos)
- ✅ Migraciones (Database Schema)

**Base de Datos:**
```
users             - Usuarios del sistema
reservations      - Reservas de estacionamiento (FK: users)
stations          - Estaciones de gasolina
fuels             - Tipos de combustible (FK: stations)
```

**Rutas disponibles (14 endpoints):**
```
GET  /parkline                  - Vista principal
POST /users                     - Crear usuario
GET  /reservations/data         - Listar reservas (JSON)
POST /reservations              - Crear reserva
PUT  /reservations/{id}         - Editar reserva
DELETE /reservations/{id}       - Eliminar reserva
GET  /stations/data             - Listar estaciones (JSON)
POST /stations                  - Crear estación
PUT  /stations/{id}             - Editar estación
DELETE /stations/{id}           - Eliminar estación
GET  /fuels/data                - Listar combustibles (JSON)
POST /fuels                     - Crear combustible
PUT  /fuels/{id}                - Editar combustible
DELETE /fuels/{id}              - Eliminar combustible
```

#### Instalación y uso:

1. **Migraciones** (ya ejecutadas):
```powershell
php artisan migrate --force
```

2. **Iniciar servidor:**
```powershell
php artisan serve
```

3. **Acceder a la aplicación:**
```
http://127.0.0.1:8000/parkline
```

#### Secciones de la UI:
- **Inicio** - Bienvenida con tarifas
- **Parqueos** - Espacios disponibles
- **Reservas** - CRUD con DataTable
- **Estaciones** - CRUD con DataTable
- **Combustibles** - CRUD con DataTable
- **Mapa** - Ubicación (botón flotante)
- **Insertar Usuario** - Modal con validación

#### Controladores:
- `ParklineController` - Vista principal
- `UserController` - CRUD usuarios
- `ReservationController` - CRUD reservas + API
- `StationController` - CRUD estaciones + API
- `FuelController` - CRUD combustibles + API

#### Modelos:
- `User` - Usuario con relación hasMany(Reservation)
- `Reservation` - Reserva con relación belongsTo(User)
- `Station` - Estación con relación hasMany(Fuel)
- `Fuel` - Combustible con relación belongsTo(Station)

#### Validación:
- **Backend:** Request validation en todos los controladores
- **Frontend:** HTML5 input validation + Bootstrap error messages
- **Seguridad:** CSRF protection, password hashing, soft deletes ready

#### Estado del proyecto:
```
✅ Sintaxis PHP - Sin errores
✅ Vistas Blade - Compiladas correctamente
✅ Rutas - Registradas (14 endpoints)
✅ Migraciones - Ejecutadas con éxito
✅ Modelos - Relaciones configuradas
✅ API - Respondiendo en JSON
✅ AJAX - Operaciones sin recargar página
✅ UI - Diseño responsivo con Bootstrap 5
```

**Proyecto listo para producción/examen ✅**
