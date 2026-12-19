# Valle Outdoor

Sitio de reservas de Valle Outdoor hecho en Laravel 12. Por ahora es la **plantilla de trabajo**: las pantallas ya están armadas igual que el maquetado y la estructura del proyecto ya está definida, para que cada quien pueda trabajar su parte sin pisar a los demás. La base de datos final, la seguridad y la optimización se van a trabajar después.

## Requisitos

- XAMPP con PHP 8.2 o más nuevo (Apache y MySQL encendidos)
- Composer

## Cómo levantarlo por primera vez

Abre una terminal dentro de `C:\xampp\htdocs\Valle_Outdoor` y corre:

```bash
composer install
cp .env.example .env            # en CMD de Windows: copy .env.example .env
php artisan key:generate
```

En phpMyAdmin (http://localhost/phpmyadmin) crea una base de datos vacía llamada `valle_outdoor` con cotejamiento `utf8mb4_unicode_ci`. El `.env` ya viene apuntando a ella con usuario `root` sin contraseña, que es lo normal en XAMPP.

```bash
php artisan migrate --seed      # crea las tablas y carga datos de ejemplo
php artisan storage:link        # para que se vean las fotos que se suben desde el panel
php artisan serve
```

Abre http://localhost:8000.

- Panel: http://localhost:8000/admin/login
- Usuario de prueba: `admin@valleoutdoor.test` / `valle2026` (solo para desarrollo, se borra antes de publicar)

Para regresar la base a como venía: `php artisan migrate:fresh --seed`.

## Qué hace cada parte

| Pantalla | Ruta | Quién la usa |
|---|---|---|
| Inicio (actividades, opiniones, galería, nosotros) | `/` | Público |
| Reservar, paso 1: fecha, horario y datos | `/servicios/{slug}/reservar` | Público |
| Reservar, paso 2: datos bancarios y comprobante | `/reservas/{folio}/pago` | Público (enlace firmado) |
| Reservar, paso 3: estado de la reserva | `/reservas/{folio}` | Público (enlace firmado) |
| Consultar mi reserva por folio y correo | `/mi-reserva` | Público |
| Pagos por validar y validación del comprobante | `/admin/reservas` | Admin |
| Servicios (CRUD completo) | `/admin/servicios` | Admin |
| Galería (subir, editar, ordenar, borrar) | `/admin/galeria` | Admin |

El cliente no tiene cuenta. Las páginas de su reserva usan **URLs firmadas**: solo quien tiene el enlace puede abrirlas, y si alguien cambia el folio en la barra de direcciones, Laravel responde 403.

## Estructura y reglas del proyecto

```
app/
├── Enums/                 Estados de la reserva y categorías de actividad
├── Exceptions/            Errores de negocio (sin cupo, servicio con reservas)
├── Http/
│   ├── Controllers/       Solo reciben la petición, llaman al Service y regresan la vista
│   │   ├── Admin/         Controladores del panel
│   │   └── Auth/          Login del panel
│   └── Requests/          Form Requests: TODAS las validaciones van aquí
│       ├── Admin/
│       ├── Auth/
│       └── Reservas/
├── Models/                Eloquent: relaciones, casts, scopes y accessors
│   └── Concerns/          Traits compartidos entre modelos
├── Policies/              Quién puede hacer qué (validar pagos, editar servicios...)
├── Providers/             Gate "acceder-admin" e idioma de las fechas
├── Services/              Lógica de negocio (cupo, folios, validación de pagos, galería)
└── Support/helpers.php    Funciones de apoyo, por ejemplo pesos(950) → "$950 MXN"

resources/views/
├── layouts/               app (sitio público) y admin (panel con barra lateral)
├── partials/              header, footer y mensajes flash
├── components/            <x-estado-reserva>, <x-estrellas>, <x-resumen-reserva>
├── home/                  index + partials/ con una sección del inicio por archivo
├── reservas/              create, pago, show
├── consulta/              index
├── auth/                  login
└── admin/
    ├── reservas/          index, show
    ├── servicios/         index, create, edit, show, _form
    └── galeria/           index, create, edit, _form

public/
├── css/                   base, layout, home, reserva, admin, responsive
├── js/                    app (global), home, reserva, admin
└── img/                   actividades/ (fotos) y marca/ (logo)
```

Reglas que seguimos:

1. **Controladores delgados.** Un método de controlador no debería pasar de unas 15 líneas. Si necesita calcular algo, eso va en un Service.
2. **Validación solo en Form Requests.** Nada de `$request->validate()` dentro del controlador. Los mensajes están en español en `lang/es/validation.php`.
3. **Autorización en Policies.** Para el panel completo existe el Gate `acceder-admin`; para acciones concretas se usa la Policy del modelo (por ejemplo, solo se puede validar una reserva que está *pendiente de validación*).
4. **Vistas por recurso.** Cada recurso tiene su carpeta con `index`, `create`, `edit` y `show` según lo que necesite. Los formularios que comparten `create` y `edit` van en `_form.blade.php`. Reservas del panel no tiene `create` ni `edit` porque las reservas las crea el cliente, y galería no tiene `show` porque la foto ya se ve completa en el listado.
5. **CSS y JS separados.** `base.css`, `layout.css` y `app.js` se cargan en todas las páginas. Lo específico de una página se agrega con `@push('estilos')` y `@push('scripts')`. No hay Vite ni npm por ahora: los archivos se sirven tal cual con `asset()`.
6. **Colores.** Usa las variables de `base.css` (`--dom`, `--sec`, `--acc`, `--hueso`, `--salvia`). No metas colores sueltos: el diseño sigue la regla 60-30-10.

## Pendientes conocidos

- **Correos.** Las pantallas dicen "te avisaremos a tu correo", pero todavía no se envía nada. Están marcados con `TODO` en `app/Services/ReservaService.php`.
- **Vencimiento del apartado de 24 h.** Las reservas sin comprobante dejan de ocupar cupo pasadas 24 horas, pero su estado no cambia solo. Falta un comando programado que las marque como vencidas.
- **Seguridad y base de datos final.** Quitar el usuario de prueba, revisar límites de subida y definir respaldos de los comprobantes (se guardan en `storage/app/private/comprobantes`, fuera de la carpeta pública).
- **Datos bancarios.** Los que salen en el paso 2 son de ejemplo y se cambian en el `.env` (`VALLE_BANCO`, `VALLE_TITULAR`, `VALLE_CLABE`).
