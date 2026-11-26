# AGENTS.md — intranet

## What this actually is

- Laravel 11 + Jetstream/Fortify (Livewire stack, all optional Jetstream features disabled, including Teams), Livewire 3, Vite 6 + Tailwind/Flowbite, PHP 8.2. `README.md` is stock Laravel boilerplate; ignore it.
- Real application code: `app/Services/sigespServices.php` (payroll queries), `app/Livewire/{Constancia,Mysql}`, `app/Http/Controllers/{constancia,recibo_pago}`, and DomPDF views under `resources/views/livewire/**/pdf`.
- `App\Livewire\Mysql` is a legacy namespace: those components read the Sigesp **PostgreSQL** data, not MySQL. Don't "fix" the name or connection without checking callers.
- Class/file names are intentionally lowercase (`sigespServices`, `calculation_services`, `constanciapdf`); preserve casing in references.

## Environment and database

- `.env` is gitignored and `.env.example` is empty (0 bytes). A fresh clone needs a hand-built `.env` (APP_KEY, DB_*, DB_PG_*, NUMERO_PERIODO_NOMINA, GERENTE_GESTION_HUMANA); the local `.env` is the only shape reference. Never commit it.
- `config/database.php` has two PostgreSQL connections: default `pgsql` uses `DB_*` for app tables (`users`, `sessions`, `cache`, `jobs`); named connection `pgsql` uses `DB_PG_*` for Sigesp `sno_*` / `srh_*` payroll tables. Both currently point at the same local `sigesp` database. Keep them distinct.
- `NUMERO_PERIODO_NOMINA` (currently `040`) is a prefix; code appends `0..4` to build payroll codes `0400..0404`.
- PDF constancia reads `public_path('img/cintillo2.png')` and `public_path('img/firma.png')`, and prints `GERENTE_GESTION_HUMANA` from `.env`. Missing images/env value change generated PDFs.

## Commands

- `composer dev` runs server + queue worker + Pail + Vite together (`composer.json` script). `npm run dev` / `npm run build` are Vite only.
- `vendor/bin/pint` is the PHP formatter. There are no test/lint scripts in `package.json` and no CI workflow in the repo.
- Tests: `php artisan test` or `vendor/bin/phpunit --filter=<pattern>`.

## Testing gotchas (verified)

- `phpunit.xml` has the sqlite env lines commented out, so tests inherit `.env` and use the real `sigesp` DB. Most Feature tests use `RefreshDatabase`; running them with defaults migrates/transacts against that DB. Force an isolated DB first, e.g. in PowerShell:
  `$env:DB_CONNECTION='sqlite'; $env:DB_DATABASE=':memory:'; php artisan test`
- The suite is not green even with sqlite: stock Jetstream tests that create users fail with `NOT NULL constraint failed: users.codemp`. `database/factories/UserFactory.php` doesn't populate the Sigesp-specific required columns (`codemp`, `codper`, `cedper`, `apeper`, `fecnacper`, `fecingadmpubper`, `fecingper`). Extend the factory before adding user-based tests; don't assume a passing baseline.

## Runtime flow worth knowing

- Every protected route uses `auth:sanctum`, Jetstream auth session, `verified`, and custom `statusPersonal` middleware; that middleware logs out anyone whose Sigesp `staper != 1`.
- Recibo flow: `FormReciboPago` dispatches `post-created` -> `Modal` computes totals -> `session('recibo_pago')` -> `generate_recibo_pago` renders the DomPDF view. The controller forgets `recibo_data` (a different key); preserve that quirk unless changing the whole flow.
- Constancia salary is the sum of both quincenas (excluding bonus concepts `0000000020` and `0000000100`, falling back to the prior month), not `sueper`; cesta tickets come from `getConstante('0001','0000000001','0501', ...)`. Keep these in sync with `calculation_services::calculateTotales()` used by the recibo.
- `.atl/skill-registry.md` is a generated index of user-level skills for subagents; follow its loading protocol when delegating. SKILL.md files remain the source of truth.
