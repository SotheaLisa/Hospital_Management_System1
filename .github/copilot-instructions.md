Project: Hospital_Management_System — AI agent instructions

Summary
- Small PHP monolithic EMR (single deploy on XAMPP). Focus on server-side PHP classes in `classes/`, includes in `inc/`, and web entry points at the repo root (e.g., `index.php`, `actions.php`).

Architecture highlights
- Single-site PHP app (no composer/autoload). DB config in `classes/Config.class.php` (defaults to local MySQL). DB helper is `classes/Db.class.php` which exposes `connect`, `fetch`, `insert`, `update`, `delete` and expects prepared-statement usage and positional bindParam values.
- Domain code lives in `classes/` using files named `Something.class.php` (e.g., `Patient.class.php`, `Doctor.class.php`, `Appointment.class.php`). Treat each class as the primary place for business logic for that entity.
- Views and wiring are PHP templates in the project root and `inc/` (header, head, sidebar). `index.php` acts as a dashboard front controller that checks `User::loggedIn()` and includes `importance.php`.
- Actions and quick routes: `actions.php` centralizes simple GET/POST action handlers (example: ?action=remove-doc triggers `Doctor::delete(...)`). Use it for small one-off endpoints.

Important conventions & patterns
- File naming: classes use `PascalCase.class.php`. Follow that pattern for new domain classes.
- DB API: use `Db::fetch($table, $columns, $whereClause, $whereValue, $orderBy, $limit, $groupBy)` for reads. When passing `whereValue` as multiple values, provide an array; positional binding is expected. Example: `Db::fetch('patients','', 'patient_no = ?', '12345','id DESC','10','')` or with multiple: `Db::fetch('table','', 'col1 = ? AND col2 = ?', ['v1','v2'], '', '', '')`.
- Redirects: use `Config::redir($page)` for safe redirects used across the app.
- Forms: Use `classes/Form.class.php` patterns for rendering Bootstrap-form markup; its constructor takes label width and method (e.g., `new Form(3, 'post')`).
- Translations: `inc/language.php` stores translations and exposes `t($key)` and `translate($key)`. The session key `$_SESSION['language']` controls the active language.

Developer workflows (how to run & debug)
- Local run: Install XAMPP, copy the folder into `htdocs` and import `database/hospital.sql` via phpMyAdmin. Default DB creds are in `classes/Config.class.php` (host=localhost, user=root, password="", dbname=hospital).
- URL: http://localhost/Hospital_Management_System
- Useful quick logins (from readme.txt): doctor: totonajoyce@gmail.com / 12345, admin: bensontesting@gmail.com / programming, patient: 0725667841 / 4066
- No automated tests found. Use the browser and PHP error logs for verification. Edit `classes/Db::returnedSQlError()` or `Db::connect()` to add more verbose logging if needed during debugging.

Integration points & external dependencies
- No external package manager used (no Composer). Static assets live in `css/` and `js/` and are loaded directly in templates.
- Database is the only external dependency; import `database/hospital.sql` to create schema and seed data.

What to watch out for (gotchas)
- The code uses manual prepared-statement binding via `bindParam` with positional indices — pay attention to parameter ordering and array vs scalar `whereValue` expectations.
- Many scripts rely on `require_once 'importance.php'` (and other includes) for initialization. Maintain include order when creating new pages.
- Some helper methods are named with inconsistent casing (e.g., `CONFIG::SYSTEM_NAME` used in templates) — follow existing usage in the file where you modify code.

Examples the agent can use directly
- Redirect: `Config::redir('login.php');`
- Fetch patients: `Db::fetch('patients', '', 'patient_no = ?', '0725667841', 'id DESC', '10', '')`
- Insert pattern: look at `Db::insert($table, array $columns, array $colValues)` and match order of column names and values.
- Translate UI string: `t('dashboard')` (defined in `inc/language.php`).

When to ask the user
- If a change requires DB schema updates, ask before altering `database/hospital.sql`.
- If a global init change is needed, confirm edits to `importance.php` and `classes/Config.class.php` first.

If this file needs more detail, tell me which areas to expand (DB schema, include flow, or a list of core classes and their responsibilities).
