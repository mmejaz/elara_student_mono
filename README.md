# ABM College: Student Portal

The portal where the students of ABM College sign in to see their dashboard, their profile and their account security.

It is one of two applications that work on the same database:

| Application | Portal slug | Purpose | Local address |
| --- | --- | --- | --- |
| Admin App ([react_inside_laravel_with_antd](https://github.com/mmejaz/react_inside_laravel_with_antd)) | `ABM` | Users, roles, portals, branches, students, teachers, activity logs | http://127.0.0.1:8001 |
| **Student Portal** (this repository) | `STUDENT` | What a student sees and does | http://localhost:8003 |

> **This project has no migrations and no seeders.** The database belongs to the Admin App, and every migration and seeder goes there. `migrate:fresh`, `db:wipe` and similar commands are blocked here, because they would delete the data of every portal.

## Contents

- [Features](#features)
- [Technology](#technology)
- [Requirements](#requirements)
- [Installation](#installation)
- [Docker](#docker)
- [Environment settings](#environment-settings)
- [Commands](#commands)
- [Project structure](#project-structure)
- [How it works](#how-it-works)
- [Adding a module](#adding-a-module)
- [Routes](#routes)
- [Tests](#tests)
- [Going live](#going-live)
- [Troubleshooting](#troubleshooting)

## Features

- **Dashboard:** attendance, classes, results and fees. The figures are sample data for now and are marked so on the page.
- **Profile:** students read their details and can change only their picture (JPG, PNG or WebP, up to 2 MB). The other details are changed in the Admin App.
- **Password & MFA:** change the password, and turn on two-factor authentication with an authenticator app such as Google Authenticator, with recovery codes.
- **Trusted devices:** after a correct code, a device can be trusted for 30 days, during which it is not asked for a code.
- **One device at a time:** signing in on another device or browser ends the earlier session.
- **Forgot password:** a reset link by email.
- **Theme settings:** light, dark or system mode, colours, corner radius and compact layout.
- **Maintenance and paused pages:** controlled from the Portals page of the Admin App.

## Technology

| Part | Used |
| --- | --- |
| Backend | PHP 8.3, Laravel 13, Laravel Fortify |
| Roles and history | spatie/laravel-permission, spatie/laravel-activitylog |
| Frontend | React 18, Ant Design 6, Tailwind CSS 4, React Router 6 |
| Data in the browser | TanStack Query (server data and sign-in), Redux Toolkit (theme settings) |
| Charts | @ant-design/charts |
| Build | Vite 4 |
| Database | MySQL 8, shared with the Admin App |

## Requirements

- PHP 8.3 or later, with Composer
- Node.js and npm
- MySQL 8
- The Admin App, installed and with its database ready

## Installation

1. **Set up the Admin App first.** It creates the tables, the portals and the roles.

2. **Put both projects next to each other.** The tests look for the Admin App under exactly this folder name:

   ```text
   www/
   ├── react_inside_laravel_with_antd/   Admin App
   └── abm_student/                      this project
   ```

   ```bash
   git clone https://github.com/mmejaz/elara_student_mono.git abm_student
   cd abm_student
   ```

3. **Install the packages.**

   ```bash
   composer install
   npm install
   ```

4. **Create the settings file.** Copy `.env.example` to `.env` and fill it in as described under [Environment settings](#environment-settings).

   Do **not** run `php artisan key:generate`. Copy `APP_KEY` from the Admin App instead.

5. **Register this app's modules and permissions.**

   ```bash
   php artisan modules:sync
   ```

   The portal with the slug `STUDENT` must already exist in the Admin App.

6. **Start the app**, in two terminals:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

7. Open http://localhost:8003 and sign in with a user who has a role in the Student portal. Users and their roles are managed in the Admin App.

## Docker

The Admin App has the Docker setup for both portals and their central database. Start it there:

```bash
cd ../react_inside_laravel_with_antd
docker compose up -d
```

On Windows, `start.cmd` in that folder starts Docker and Vite for both portals at once.

This portal is then at http://localhost:8003. Vite stays outside Docker, so run `npm run dev` in this project as well. The [Admin App's README](https://github.com/mmejaz/react_inside_laravel_with_antd#docker) has the details.

Artisan commands go through the `student` container, for example `docker compose exec student php artisan modules:sync`, run in the Admin App's folder.

## Environment settings

| Setting | Value |
| --- | --- |
| `APP_KEY` | **The same as in the Admin App.** Emails are encrypted with it. With another key they cannot be read, and nobody can sign in. |
| `APP_URL` | The real address of this app, locally `http://localhost:8003`. The links in emails start with it. |
| `PORTAL_SLUG` | `STUDENT`. The portal this app runs as. |
| `SERVER_HOST`, `SERVER_PORT` | `localhost` and `8003`, used by `php artisan serve`. |
| `DB_*` | The same database as the Admin App. |
| `SESSION_DRIVER` | `database`, in both apps. The one-device rule depends on it. |
| `SESSION_COOKIE` | `abm_student_session`. It must differ from the Admin App's. |
| `LOCAL_DISK_ROOT` | The full path of the Admin App's `storage/app` folder, where the profile pictures are. |
| `MAIL_*` | The mail server, for the password reset emails. |

Never commit `.env`.

## Commands

| Command | What it does |
| --- | --- |
| `php artisan serve` | Starts the backend on port 8003 |
| `npm run dev` | Starts Vite on port 5174 (the Admin App uses 5173) |
| `npm run build` | Builds the frontend for the live site |
| `php artisan modules:sync` | Writes the modules and their permissions to the database |
| `php artisan test` | Runs the tests |

## Project structure

```text
app/
├── Actions/Fortify/    Sign-in, password change and password reset
├── Auth/               Finds a user by the hash of the email
├── Casts/              Encrypts and decrypts the email
├── Console/Commands/   modules:sync
├── Contracts/          What a model needs to have a history
├── Http/
│   ├── Controllers/    Thin: they call a service and return a response
│   ├── Middleware/     Portal closed, portal access
│   ├── Requests/       Validation
│   ├── Resources/      The shape of the JSON
│   └── Responses/      The answer of the password reset form
├── Listeners/          One device, trusted devices, two-factor history
├── Models/             Eloquent models, shared with the Admin App
├── Rules/              Unique email, by its hash
├── Services/           The business logic
└── Support/            The current portal and branch

resources/js/
├── components/         Shared components: topbar, drawers, tables, theme
├── config/             Navigation, modules, themes, query client
├── gateway/            Requests to Laravel
├── hooks/              Sign-in, server data, permissions, theme
├── layouts/            The page frame with sidebar and topbar
├── modules/            One folder per module, with its pages and components
├── routes/             The React routes
├── store/              Redux: theme settings
└── utils/              Small helpers
```

### Conventions

- Controllers stay thin. The logic goes in `app/Services`, with Eloquent and without raw SQL.
- Changes are recorded through `ActivityService`, so they show in the Admin App's activity logs.
- Server data goes through TanStack Query. Redux is only for the theme settings.
- The design uses Ant Design and Tailwind utilities, without custom CSS.
- Models, services and sign-in code are shared with the Admin App by copy. Change such a file in both projects.

## How it works

### Portals and permissions

A role belongs to one portal, so each user can have a different role in each portal. A user can sign in here only with at least one permission in the Student portal. A user without one is refused at sign-in, and if the last permission is taken away, the session ends with the next request.

A Super Admin can sign in to the Admin App only (`super_admin_enters` in `config/app.php`).

### Sign-in

Fortify handles sign-in with a normal Laravel session, so there are no API tokens. The React app calls the endpoints under `/api`, which are defined in `routes/web.php` because they need that session. When a session has ended, the page goes to the login screen by itself once the user returns to the tab.

### Encrypted emails

`users.email` is stored encrypted, so `where('email', ...)` finds nothing. Users are looked up by the `email_hash` column, with `EncryptedEmail::hash()`. Unique emails are checked with the `UniqueEmail` rule.

### Branches

The college has several branches. A model that belongs to a branch uses the `BelongsToBranch` trait and has a `branch_id`, and its queries are then limited to the branches of the signed-in user.

### Closing the portal

Both are switched on the Portals page of the Admin App:

| | Maintenance | Paused |
| --- | --- | --- |
| For | A short job | Closing the portal until further notice |
| Key link | Lets you in | Does not work |
| Message | The one written for the portal | A fixed message |

## Adding a module

1. Create `resources/js/modules/<name>/` with a `pages` folder and a `module.json`:

   ```json
   {
       "key": "attendance",
       "label": "Attendance",
       "path": "/attendance",
       "page": "AttendancePage",
       "permissions": ["view"],
       "menu": {
           "group": "Academics",
           "icon": "CalendarOutlined",
           "order": 20
       }
   }
   ```

2. Write the page in `pages/AttendancePage.jsx`. Its route and menu entry come from `module.json`. An icon that is not used yet must first be added to `ICONS` in `resources/js/config/navigation.jsx`.
3. Add the controller, the service and the routes in `routes/web.php`, protected by the permission.
4. If it needs a table, write the migration **in the Admin App**.
5. Run `php artisan modules:sync` in this project.
6. Give the new permission to a role in the Admin App, and add tests.

## Routes

| Method | Address | Purpose |
| --- | --- | --- |
| GET | `/api/user` | The signed-in user with their permissions |
| GET | `/api/profile` | The profile |
| GET, POST, DELETE | `/api/profile/picture` | Show, change or remove the picture |
| GET | `/api/two-factor` | The state of two-factor authentication |

Sign-in, sign-out, password and two-factor endpoints come from Fortify. `php artisan route:list` shows them all. Every other address opens the React app.

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database and refuse to start on any other, so the real data is safe. They take the tables from the Admin App's migrations, so `react_inside_laravel_with_antd` must be in the folder next to this project.

## Going live

- [ ] `APP_ENV=production` and `APP_DEBUG=false`
- [ ] `APP_URL` is the real `https://` address
- [ ] `APP_KEY` is the same as in the Admin App, with a safe backup of it
- [ ] `SESSION_DRIVER=database` and `SESSION_SECURE_COOKIE=true`
- [ ] `LOCAL_DISK_ROOT` points to the Admin App's `storage/app`
- [ ] A working mail server in `MAIL_*`
- [ ] The migrations have been run in the Admin App
- [ ] `composer install --no-dev --optimize-autoloader` and `npm run build`
- [ ] `php artisan modules:sync`

## Troubleshooting

| Problem | Likely cause |
| --- | --- |
| Correct password, but sign-in is refused | The user has no permission in the Student portal, or `APP_KEY` differs from the Admin App's |
| Signed out again and again | The same user is signed in on another device, or `SESSION_DRIVER` is not `database` |
| "Page expired" (419) while both apps are open | Both run on the same host name. Open this one at `localhost` and the Admin App at `127.0.0.1` |
| Profile pictures are missing | `LOCAL_DISK_ROOT` is empty or wrong |
| A blank page | Vite is not running, or `npm run build` has not been run |
| A new module does not show | Run `php artisan modules:sync`, give a role the permission, and check that the module is not hidden in Module Lookups |
| The tests do not start | The Admin App is not in the folder next to this project |
