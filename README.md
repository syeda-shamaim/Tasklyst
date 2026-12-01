# Tasklyst

A beginner-friendly task management app built with **Laravel 13**, **PHP 8.3+**, **MySQL**, **Blade** and **Bootstrap 5**.

Users register, complete their profile, create **projects**, add **tasks** to those projects and label tasks with **categories**. Every user only sees and changes their own projects and tasks.

---

## Table of Contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Installation](#installation)
4. [Demo Accounts](#demo-accounts)
5. [Database Design](#database-design)
6. [Eloquent Relationships](#eloquent-relationships)
7. [Scopes](#scopes)
8. [Middleware](#middleware)
9. [Authorization (Policies)](#authorization-policies)
10. [Validation](#validation)
11. [Project Structure: Important Files](#project-structure-important-files)
12. [Routes](#routes)
13. [Running the Tests](#running-the-tests)
14. [Deploying to AWS](#deploying-to-aws-notes)

---

## Features

| Area | What you can do |
|------|-----------------|
| Authentication | Register, log in, log out. All app pages are protected. |
| Profile | Each user fills in a profile (phone, job title, bio). Required before using the app. |
| Projects | Create, view, edit, delete. Status: `pending` or `completed`. Filter by status. |
| Tasks | Create, view, edit, delete. Every task belongs to a project. Status: `pending`, `in_progress`, `completed`. Optional due date. Filter by status. |
| Categories | Create, view, edit, delete. Assign several categories to a task (checkboxes on the task form) or assign/remove one at a time on the task page. |
| Dashboard | Counts of projects and tasks per status (click a card to see that list), the 5 newest tasks, and a *Getting started* checklist for new users. |

The frontend is plain Blade with Bootstrap 5 and Bootstrap Icons loaded from a CDN. There is no React, Vue, API, or custom JavaScript, and you do **not** need `npm` to run the app.

### User-friendly touches

| Feature | How it works |
|---------|--------------|
| Getting started checklist | Shown on the dashboard until the user has at least one task, with buttons for the next step |
| Progress bars | Projects show "3/4 tasks completed" (`withCount()` + the `byStatus()` scope, `<x-progress>` component) |
| Overdue warning | Unfinished tasks with a due date before today are shown in red with an **Overdue** badge (`Task::isOverdue()`, `<x-due-date>` component) |
| Helpful empty pages | Empty lists explain what the page is for and show a button to create the first item |
| Breadcrumbs | Project, task and category pages show where you are, e.g. *Projects / Website / Design home page* |
| Clear feedback | Success messages can be closed with ×. A red notice appears when a form has errors, and each field shows its own message |
| Form hints | Placeholders (e.g. "e.g. Website Redesign"), the cursor starts in the first field, and the register page explains the password rule |
| Mobile menu | On phones the sidebar is hidden behind a ☰ button (Bootstrap's `collapse` component) |
| Friendly error pages | Custom 403, 404, 419 (page expired), 429 (too many attempts) and 500 pages with a *Go to Dashboard* button, in `resources/views/errors` |

---

## Requirements

- PHP **8.3** or newer, with the `pdo_mysql`, `mbstring`, `openssl` and `fileinfo` extensions (`pdo_sqlite` is only needed to run the tests)
- Composer 2
- MySQL 8 (or MariaDB 10.6+)

On Windows, [XAMPP](https://www.apachefriends.org/) provides PHP and MySQL (MariaDB).

---

## Installation

```bash
# 1. Get the code
git clone <your-repository-url> tasklyst
cd tasklyst

# 2. Install PHP dependencies
composer install

# 3. Create your environment file and app key
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

4. Create an empty MySQL database:

```sql
CREATE DATABASE task_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. Check the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

6. Create the tables and the starting categories, then start the server:

```bash
php artisan migrate --seed
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser, click **Register** to create your account, then fill in your profile.

The database starts empty: no users, projects or tasks. `--seed` only adds six starting categories (Bug, Feature, Design, Testing, Documentation, Urgent), which you can rename or delete on the Categories page.

> **Warning:** `php artisan migrate:fresh --seed` deletes **all** data and rebuilds the tables. Only use it when you really want to start over.

---

## Demo Accounts

The project includes optional sample data for demos and code reviews. **It is not loaded by default.** To add it to your database, run:

```bash
php artisan db:seed --class=SampleDataSeeder
```

This creates the following users. Every password is **`password`**.

| Email | Has a profile? | Data |
|-------|---------------|------|
| `demo@example.com` | Yes | 3 projects, 12 tasks |
| `jane@example.com` | Yes | 3 projects, 12 tasks (use this account to check you can't see another user's data) |
| `new@example.com` | **No** | Shows the profile middleware: every page redirects to *My Profile* until the profile is saved |

Run `php artisan db:seed` (the categories) before `SampleDataSeeder`, because the sample tasks are labelled with those categories.

---

## Database Design

```
users ──1:1── user_profiles
  │
  1
  │
  N
projects ──1:N── tasks ──N:M── categories
                          (category_task pivot)
```

| Table | Columns | Constraints |
|-------|---------|-------------|
| `users` | id, name, email, password, timestamps | `email` unique |
| `user_profiles` | id, **user_id**, phone, job_title, bio, timestamps | `user_id` → users.id, **unique** (one profile per user), cascade on delete |
| `projects` | id, **user_id**, name, description, status, timestamps | `user_id` → users.id, cascade on delete; `status` enum(pending, completed) default pending |
| `tasks` | id, **project_id**, title, description, status, due_date, timestamps | `project_id` → projects.id, cascade on delete; `status` enum(pending, in_progress, completed) default pending |
| `categories` | id, name, timestamps | `name` unique |
| `category_task` | id, **category_id**, **task_id**, timestamps | both foreign keys cascade on delete; unique(category_id, task_id) |

**Cascade deletes:** deleting a user deletes their profile and projects. Deleting a project deletes its tasks. Deleting a task or a category removes the matching rows from `category_task`.

The pivot table is named `category_task` because Laravel expects the two singular model names in **alphabetical order**, joined by an underscore.

---

## Eloquent Relationships

All relationships are defined in `app/Models`. The app uses these methods instead of writing SQL joins by hand.

| Relationship | Code | Example usage |
|--------------|------|---------------|
| User **hasOne** UserProfile | `User::profile()` → `$this->hasOne(UserProfile::class)` | `$user->profile->job_title` |
| UserProfile **belongsTo** User | `UserProfile::user()` → `$this->belongsTo(User::class)` | `$profile->user->name` |
| User **hasMany** Projects | `User::projects()` → `$this->hasMany(Project::class)` | `$user->projects()->create([...])` |
| Project **belongsTo** User | `Project::user()` → `$this->belongsTo(User::class)` | `$project->user->email` |
| Project **hasMany** Tasks | `Project::tasks()` → `$this->hasMany(Task::class)` | `$project->tasks` |
| Task **belongsTo** Project | `Task::project()` → `$this->belongsTo(Project::class)` | `$task->project->name` |
| Task **belongsToMany** Categories | `Task::categories()` → `$this->belongsToMany(Category::class)` | `$task->categories()->sync([1, 2])` |
| Category **belongsToMany** Tasks | `Category::tasks()` → `$this->belongsToMany(Task::class)` | `$category->tasks` |
| *Extra:* User **hasManyThrough** Tasks | `User::tasks()` → `$this->hasManyThrough(Task::class, Project::class)` | `$user->tasks()->byStatus('pending')` |

The extra `hasManyThrough` relationship goes **users → projects → tasks**. It lets the Tasks page and the dashboard load "all tasks of all my projects" in a single query.

### Working with the many-to-many pivot table

| Method | What it does | Where it is used |
|--------|--------------|------------------|
| `sync([ids])` | Makes the task have **exactly** these categories: adds the missing ones and removes the rest | `TaskController@store` / `@update` (checkboxes) |
| `syncWithoutDetaching([id])` | Adds a category but keeps the existing ones. Does nothing if the category is already there | `TaskCategoryController@store` (Assign button) |
| `detach(id)` | Removes one category from the task | `TaskCategoryController@destroy` (Remove button) |

`->withTimestamps()` on both `belongsToMany` relationships fills `created_at`/`updated_at` in the pivot table.

---

## Scopes

Local scopes are reusable query conditions defined on a model. A method named `scopeXxx` is called as `xxx()`.

| Scope | Defined in | Call it like this |
|-------|-----------|-------------------|
| `scopeCompleted()` | `app/Models/Project.php` | `Project::completed()->get()` / `$user->projects()->completed()->count()` |
| `scopePending()` | `app/Models/Project.php` | `Project::pending()->get()` |
| `scopeByStatus($status)` | `app/Models/Task.php` | `Task::byStatus('in_progress')->get()` |

They are used in `ProjectController@index` and `TaskController@index` (status filter buttons) and in `DashboardController` (the counts).

The scopes use `projects.status` and `tasks.status` instead of a bare `status`. Without the table name, `$user->tasks()->byStatus(...)` fails with an "ambiguous column" error because that query joins `tasks` with `projects`, and both tables have a `status` column.

---

## Middleware

**File:** `app/Http/Middleware/EnsureProfileIsComplete.php`

```php
public function handle(Request $request, Closure $next): Response
{
    if ($request->user()->profile === null) {
        return redirect()->route('profile.edit')
            ->with('warning', 'Please complete your profile before continuing.');
    }

    return $next($request);
}
```

- It is registered with the alias `profile.complete` in `bootstrap/app.php` (Laravel 11+ no longer has `app/Http/Kernel.php`).
- In `routes/web.php` it protects the dashboard, projects, tasks and categories routes.
- The profile routes are **not** behind it. Otherwise a user without a profile could never reach the page where they create one.
- A profile is only saved after the form passes validation (phone and job title are required), so "has a profile" means "profile is complete".

The app also uses Laravel's built-in middleware:

- `auth` sends guests to the login page.
- `guest` keeps logged-in users away from the login and register pages.
- `throttle:5,1` allows at most 5 login attempts per minute.

---

## Authorization (Policies)

**Files:** `app/Policies/ProjectPolicy.php`, `app/Policies/TaskPolicy.php`

Laravel finds each policy automatically from its name (`Project` → `ProjectPolicy`). Every controller method that works on a single record calls the policy first:

```php
Gate::authorize('update', $project);   // responds with 403 Forbidden if the policy returns false
```

| Policy | Rule used in `view`, `update` and `delete` |
|--------|--------------------------------------|
| `ProjectPolicy` | `$user->id === $project->user_id` |
| `TaskPolicy` | `$user->id === $task->project->user_id` (a task's owner is the owner of its project) |

Two more layers stop users from reaching other people's data:

- **Lists** only load the user's own records: `$request->user()->projects()` and `$request->user()->tasks()`.
- **Creating a task** validates `project_id` with `Rule::exists('projects', 'id')->where('user_id', $this->user()->id)`, so nobody can add a task to someone else's project.

**Categories** are shared labels (like tags), so they have no owner and no policy. Any logged-in user can manage them. The category pages only count and list the logged-in user's own tasks.

---

## Validation

Every form is validated before anything is saved. Invalid input sends the user back to the form, where each field shows its error message (`@error`) and keeps what they typed (`old()`).

| Form | Where the rules are | Main rules |
|------|----------------------|------------|
| Register | `RegisterController@store` | name required; email required, valid, unique; password confirmed, min 8 chars |
| Login | `LoginController@store` | email and password required |
| Profile | `app/Http/Requests/ProfileRequest.php` | phone and job_title required; bio optional |
| Project | `app/Http/Requests/ProjectRequest.php` | name required; status must be pending/completed |
| Task | `app/Http/Requests/TaskRequest.php` | project must exist **and belong to you**; title required; status in list; due_date a date; each category must exist |
| Category | `app/Http/Requests/CategoryRequest.php` | name required, max 50, unique (the category being edited is ignored) |
| Assign category | `TaskCategoryController@store` | category_id required and must exist |

**Form Request** classes keep the rules out of the controller and share them between `store` and `update`. The two auth forms are small enough to use `$request->validate()` directly.

---

## Project Structure: Important Files

### Models (`app/Models`)

| File | Purpose |
|------|---------|
| `User.php` | Relationships `profile()`, `projects()`, `tasks()`. The `hashed` cast hashes passwords automatically. |
| `UserProfile.php` | `user()` relationship |
| `Project.php` | `user()`, `tasks()`, `scopeCompleted()`, `scopePending()`, `STATUSES` constant |
| `Task.php` | `project()`, `categories()`, `scopeByStatus()`, `isOverdue()`, `STATUSES` constant, `due_date` cast to a date |
| `Category.php` | `tasks()` relationship |

The models use Laravel 13's `#[Fillable([...])]` attribute to list the columns that may be mass-assigned. `Project` leaves out `user_id` on purpose: it is always set by creating the project through `$user->projects()->create(...)`.

### Controllers (`app/Http/Controllers`)

| Controller | Methods | Description |
|------------|---------|-------------|
| `Auth/RegisterController` | `create`, `store` | Shows the register form; creates the user, logs them in and sends them to the profile page |
| `Auth/LoginController` | `create`, `store`, `destroy` | Shows the login form; logs in with `Auth::attempt()`; logs out and clears the session |
| `ProfileController` | `edit`, `update` | `update` uses `profile()->updateOrCreate()`: it creates the profile the first time and updates it after that |
| `DashboardController` | `__invoke` | Single-action controller. Counts projects and tasks with the scopes |
| `ProjectController` | resource (7 methods) | CRUD + status filter. Checks `ProjectPolicy` on single projects |
| `TaskController` | resource (7 methods) | CRUD + status filter. Saves categories with `sync()`. Checks `TaskPolicy` |
| `TaskCategoryController` | `store`, `destroy` | Assigns one category to a task / removes one |
| `CategoryController` | resource (7 methods) | Category CRUD. `show` lists the user's tasks in that category |

What the resource methods do:

| Method | HTTP | Purpose |
|--------|------|---------|
| `index` | GET `/projects` | list |
| `create` | GET `/projects/create` | show the empty form |
| `store` | POST `/projects` | save the new record |
| `show` | GET `/projects/{id}` | details page |
| `edit` | GET `/projects/{id}/edit` | show the filled form |
| `update` | PUT `/projects/{id}` | save the changes |
| `destroy` | DELETE `/projects/{id}` | delete the record |

### Other important files

| File | Purpose |
|------|---------|
| `routes/web.php` | All routes, grouped by the `guest`, `auth` and `profile.complete` middleware |
| `bootstrap/app.php` | Registers the `profile.complete` middleware alias |
| `app/Providers/AppServiceProvider.php` | `Paginator::useBootstrapFive()` so pagination links use Bootstrap styling |
| `app/Http/Requests/*` | Form Request validation classes |
| `app/Policies/*` | Authorization rules |
| `database/migrations/2026_11_30_*` | The five app tables (profiles, projects, tasks, categories, pivot) |
| `database/factories/*` | Fake data generators, used by the seeders and the tests |
| `database/seeders/DatabaseSeeder.php` | Default seeder: only calls `CategorySeeder` (no fake data) |
| `database/seeders/CategorySeeder.php` | Creates the six starting categories |
| `database/seeders/SampleDataSeeder.php` | Optional: creates demo users with profiles, projects, tasks and categories. Run it only on purpose |

### Views (`resources/views`)

| View | Purpose |
|------|---------|
| `layouts/app.blade.php` | Main layout: top navbar, sidebar, flash messages, content area |
| `layouts/guest.blade.php` | Simple centered layout for the login and register pages |
| `partials/alerts.blade.php` | Shows `success`/`warning` flash messages |
| `components/status-badge.blade.php` | `<x-status-badge :status="..." />` shows a colored status label |
| `components/due-date.blade.php` | `<x-due-date :task="..." />` shows the due date, in red with an *Overdue* badge when late |
| `components/progress.blade.php` | `<x-progress :done="3" :total="4" />` shows a small progress bar |
| `errors/*.blade.php` | Friendly error pages. Laravel automatically uses `errors/{code}.blade.php` for that HTTP status |
| `dashboard.blade.php` | Statistic cards and the recent tasks table |
| `auth/*`, `profile/edit` | Auth and profile forms |
| `projects/*`, `tasks/*`, `categories/*` | `index`, `show`, `create`, `edit` + a shared `_form` partial |

Each `create` and `edit` view includes the same `_form.blade.php` partial, so the form fields are written only once. Delete buttons are small forms that send `@method('DELETE')` and ask for confirmation with the browser's `confirm()` dialog.

---

## Routes

```
GET   /                 → redirects to /dashboard

guest:
GET   /register, POST /register
GET   /login,    POST /login     (throttle: 5 attempts per minute)

auth:
POST  /logout
GET   /profile,  PUT /profile

auth + profile.complete:
GET   /dashboard
      /projects    (resource)
      /tasks       (resource)
      /categories  (resource)
POST   /tasks/{task}/categories             → assign a category
DELETE /tasks/{task}/categories/{category}  → remove a category
```

Run `php artisan route:list --except-vendor` to see the full list.

---

## Running the Tests

The project has **42 feature tests** in `tests/Feature`. They cover authentication, the profile middleware, CRUD for every resource, validation, the scopes, the pivot table, the policies (403 when opening another user's project or task) and the user-friendly features (overdue tasks, progress, empty states, error pages).

```bash
php artisan test
```

The tests use an in-memory SQLite database (set in `phpunit.xml`), so they never touch your MySQL data.

---

## Deploying to AWS (notes)

The app is a standard Laravel app, so it runs on EC2, Elastic Beanstalk or Lightsail with an RDS MySQL database. Things to set up in production:

1. Set these in the production `.env`: `APP_ENV=production`, `APP_DEBUG=false`, the real `APP_URL`, and the RDS `DB_*` values.
2. Run:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate        # only on the first deploy
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Point the web server's document root at the **`public/`** folder.
4. Make `storage/` and `bootstrap/cache/` writable by the web server user.
5. Run `php artisan db:seed --force` once to add the starting categories. Do **not** run `SampleDataSeeder` in production.

Sessions and cache use the database driver by default (`SESSION_DRIVER=database`). That keeps working when you run more than one server, because every server shares the same RDS database.
