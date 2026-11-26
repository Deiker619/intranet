# Intranet — Portal de Recursos Humanos

Portal interno para empleados de la **Fundación Misión José Gregorio Hernández**. Permite iniciar sesión con la cédula, consultar el recibo de pago por mes/período de nómina y generar la constancia de trabajo en PDF. La información de empleados, cargos, sueldos, asignaciones y deducciones se lee del sistema de nómina **Sigesp** (PostgreSQL); el portal no modifica esas tablas.

## 1. Descripción general

| Capacidad | Qué hace |
| --- | --- |
| Acceso de empleados | Login por cédula y contraseña, sesión persistente, cierre de sesión y opciones de perfil. |
| Validación de empleado | Al entrar, verifica que el empleado esté activo en nómina (`staper = 1`); si no, cierra la sesión. |
| Recibos de pago | Consulta los períodos de nómina disponibles, muestra asignaciones y deducciones de primera y segunda quincena, calcula totales y genera el PDF. |
| Constancia de trabajo | Genera un PDF con datos personales, cargo, fecha de ingreso, sueldo mensual en letras y número, bono de alimentación, firma y vigencia de 3 meses. |
| Usuarios | Cada empleado tiene una cuenta propia. Los datos del usuario autenticado determinan qué información se muestra. No hay roles de administrador. |
| Integración Sigesp | Consulta tablas `sno_*` y `srh_*` mediante una conexión PostgreSQL dedicada. |
| Tareas programadas | Comando `app:daily` registrado cada minuto; actualmente solo escribe en el log. |

## 2. Tecnologías

| Capa | Tecnología |
| --- | --- |
| Backend | PHP 8.2, Laravel 11 |
| Autenticación | Laravel Fortify + Jetstream (stack Livewire), Sanctum |
| Interfaz | Livewire 3, Blade, Tailwind CSS, Flowbite, Vite 6 |
| PDF | DomPDF, `kwn/number-to-words` para el salario en letras |
| Base de datos | PostgreSQL: una conexión para datos de la app y otra para Sigesp |
| Calidad | PHPUnit 11, Laravel Pint, Laravel Pail |

Idioma de la interfaz: español (`APP_LOCALE=es`). Zona horaria configurada en el entorno local: `UTC`.

## 3. Arquitectura y módulos

### Mapa rápido

```text
Empleado → Login (cédula) → middleware statusPersonal → Dashboard
                                      ├─→ Constancia → sigespServices → DomPDF → constancia.pdf
                                      └─→ Recibo → FormReciboPago → Modal → sesión → recibo_pago_pdf → PDF
```

### Módulos principales

| Módulo | Código responsable | Responsabilidad |
| --- | --- | --- |
| Autenticación | `config/fortify.php`, `app/Actions/Fortify/`, `app/Models/User.php` | Login por `cedper`, registro, restablecimiento de contraseña, actualización de perfil y 2FA. |
| Control de acceso | `app/Http/Middleware/statusPersonal.php` | Consulta el estado del empleado en Sigesp; si no está activo, cierra sesión y redirige al login. |
| Dashboard | `routes/web.php`, `resources/views/dashboard.blade.php` | Ubica el formulario de recibos y el enlace a la constancia. |
| Constancia | `app/Livewire/Constancia/`, `app/Http/Controllers/constancia/constanciapdf.php` | Obtiene los datos del empleado, arma el texto de la constancia y descarga el PDF. |
| Recibos de pago | `app/Livewire/Mysql/FormReciboPago.php`, `Modal.php`, `Asignaciones.php`, `Deducciones.php` | Selecciona mes, muestra el detalle por quincena en un modal y envía los datos a la ruta de generación. |
| Generación de recibo | `app/Http/Controllers/recibo_pago/recibo_pago_pdf.php`, `app/Services/calculation_services.php` | Lee los datos desde la sesión, totaliza asignaciones/deducciones y renderiza el PDF. |
| Servicio Sigesp | `app/Services/sigespServices.php` | Centraliza todas las consultas de nómina: períodos, empleado, constancia, cesta tickets, estado y totales. |
| Datos y usuarios | `database/migrations/`, `database/seeders/create_all_users_sigesp.php` | Crea las tablas de la app y sincroniza los usuarios desde `sno_personal`. |
| Programación | `routes/console.php`, `app/Console/Commands/daily.php` | Registra `app:daily` cada minuto. |
| Diseño | `tailwind.config.js`, `resources/css/app.css`, `public/img/` | Estilos, animaciones e imágenes usadas por los PDF. |

### Notas de arquitectura

- Hay **dos conexiones PostgreSQL**: la conexión por defecto (`DB_*`) guarda `users`, `sessions`, `cache` y `jobs`; la conexión nombrada `pgsql` (`DB_PG_*`) lee las tablas de Sigesp. Ambas apuntan hoy a la base local `sigesp`, pero cumplen roles distintos.
- El namespace `App\Livewire\Mysql` es un nombre heredado: esos componentes consultan Sigesp por PostgreSQL, no MySQL.
- `NUMERO_PERIODO_NOMINA=040` es un prefijo. El servicio prueba `0400`, `0401`, `0402`, etc., hasta encontrar la nómina del empleado.
- Los nombres de varias clases y archivos son minúsculos (`sigespServices`, `calculation_services`, `constanciapdf`). Se conservan para no romper referencias existentes.

## 4. Flujo de uso

1. El empleado entra con su **cédula** y contraseña. El middleware `statusPersonal` valida que siga activo en nómina.
2. En el dashboard elige un mes. `getPeriodos()` obtiene los períodos desde `sno_hperiodo`.
3. El modal muestra asignaciones y deducciones de la primera y, si están cargadas, de la segunda quincena, con totales y neto a cobrar.
4. El botón de exportación guarda los datos en la sesión (`recibo_pago`) y la ruta `generate_recibo_pago` devuelve el PDF.
5. Desde **Constancia**, un botón genera `constancia.pdf` con la plantilla de Sigesp y el salario calculado.

Cálculos de la constancia: el salario mostrado es la suma de las dos quincenas del mes, excluyendo los conceptos de bono vacacional `0000000020` y `0000000100`. Si la segunda quincena aún no está cargada, se usa el mes anterior; si no hay datos, cae al sueldo base. El bono de alimentación se toma del concepto `0000000001` de la nómina `0501`.

## 5. Requisitos y configuración

### Requisitos

- PHP 8.2 con extensiones PostgreSQL, DOM y mbstring.
- Composer y Node.js con npm.
- PostgreSQL con la base de datos de Sigesp disponible.
- Para pruebas: extensión SQLite (pdo_sqlite).

### Instalación

```bash
composer install
npm ci
# Crear .env manualmente: .env.example está vacío.
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
```

Para desarrollo con todos los servicios a la vez:

```bash
composer dev
```

`composer dev` levanta `php artisan serve`, `php artisan queue:listen`, `php artisan pail` y Vite en paralelo.

### Variables de entorno críticas

| Variable | Uso |
| --- | --- |
| `APP_KEY`, `APP_URL`, `APP_LOCALE`, `APP_TIMEZONE` | Configuración base de Laravel. |
| `DB_*` | Conexión por defecto: usuarios, sesiones, caché y colas. |
| `DB_PG_*` | Conexión a las tablas de nómina de Sigesp. |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | En `database` en el entorno local; requieren las tablas de las migraciones. |
| `NUMERO_PERIODO_NOMINA` | Prefijo de nómina; valor local: `040`. |
| `GERENTE_GESTION_HUMANA` | Nombre impreso en la constancia. |

`.env` está excluido de Git y contiene credenciales: no se debe versionar. El seeder crea los usuarios desde `sno_personal` con la **cédula como contraseña inicial**; cambiar ese valor antes de exponer el sistema.

## 6. Comandos útiles

| Comando | Propósito |
| --- | --- |
| `composer dev` | Servidor, cola, logs y Vite en paralelo. |
| `npm run dev` / `npm run build` | Desarrollo o compilación de assets. |
| `php artisan migrate` | Aplicar migraciones en la conexión por defecto. |
| `php artisan db:seed` | Importar empleados de Sigesp como usuarios. |
| `vendor/bin/pint` | Formatear código PHP. |
| `php artisan test` | Ejecutar PHPUnit. |
| `php artisan queue:listen --tries=1` | Procesar la cola en desarrollo. |
| `php artisan schedule:run` | Ejecutar la tarea programada. |

## 7. Estado actual y limitaciones

- No hay roles ni permisos por tipo de usuario: todo empleado activo ve los mismos módulos.
- El registro de Fortify está configurado, pero `app/Actions/Fortify/CreateNewUser.php` no llena los campos obligatorios del empleado (`codemp`, `codper`, `cedper`, `apeper`, fechas). La vía operativa es el seeder o una creación administrada.
- La verificación de correo no está habilitada en Fortify, pero las rutas protegidas aplican el middleware `verified`. Revisar `email_verified_at` de los usuarios importados antes de desplegar.
- El enlace de recuperación de contraseña está oculto en la vista de login, aunque la funcionalidad existe en la configuración.
- `phpunit.xml` no fuerza SQLite: las pruebas heredan `.env` y pueden afectar la base real. Para aislarlas, en PowerShell: `$env:DB_CONNECTION='sqlite'; $env:DB_DATABASE=':memory:'; php artisan test`.
- Incluso con SQLite, las pruebas que crean usuarios fallan porque `database/factories/UserFactory.php` no incluye los campos obligatorios de Sigesp.
- La plantilla de la constancia se procesa con `eval()` desde `sno_constanciatrabajo.concont`; cualquier cambio en ese texto debe revisarse con cuidado.
- `app:daily` solo escribe `Tarea programada ejecutada` en el log; no realiza procesamiento de nómina.

## 8. Verificación rápida

- [ ] Login con cédula de un empleado activo en Sigesp.
- [ ] Dashboard muestra el saludo y el selector de meses.
- [ ] Un mes con quincenas cargadas muestra asignaciones, deducciones y totales.
- [ ] El recibo PDF se descarga/abre con datos del empleado.
- [ ] La constancia PDF muestra nombre, cargo, fecha de ingreso, sueldo en letras y firma.
- [ ] Un empleado inactivo es redirigido al login con el mensaje de acceso no autorizado.

Para convenciones internas y detalles de ejecución para agentes, ver `AGENTS.md`.
