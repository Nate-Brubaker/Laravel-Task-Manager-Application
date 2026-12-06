# Laravel Task Manager

A simple task manager built with Laravel and Bootstrap 4. You can create, view, edit and delete tasks, and mark each task as Pending or Completed.

## Features

- Create a task with a title (required), description (optional) and status (Pending or Completed)
- View all tasks in a table showing title, creation date and status, newest first, 10 per page
- Edit a task, with the same validation as creating one
- Delete a task after confirming in a Bootstrap modal
- Switch a task between Pending and Completed with one click
- Completed tasks show a green badge and a greyed-out row; pending tasks show a yellow badge
- Validation errors appear under each field, and a success message appears after every change

## Tech stack

- Laravel 12 (PHP 8.2+)
- SQLite database
- Blade templates
- Bootstrap 4.6 (loaded from a CDN)
- Pest for tests

## Approach

- **Model and migration:** one `Task` model and one `tasks` table. The `status` column is an enum, so the database only accepts `pending` or `completed`. The model's `$fillable` list protects against mass assignment.
- **Routes:** `Route::resource` creates the standard RESTful routes for tasks. The `show` route is removed because the list and the edit form already show everything. One extra `PATCH` route toggles a task's status.
- **Controller:** `TaskController` validates input in `store()` and `update()` and saves only the validated data. Route model binding loads each task from the URL and returns a 404 if it doesn't exist.
- **Views:** a shared layout (`layouts/app.blade.php`) holds the Bootstrap setup and success messages. The create and edit pages share one form partial (`tasks/_form.blade.php`), so the fields are only written once.
- **Status toggle:** a small form rather than a link, because it changes data. Links send GET requests, which shouldn't change anything.

## Assumptions

- It's a single-user app, so there's no login.
- Tasks are listed newest first.
- The list shows the creation date only, not the time.
- Bootstrap is loaded from a CDN, so the pages need an internet connection to be styled.
- Statuses are stored in lowercase (`pending`, `completed`) and displayed with a capital letter.

## Setup

### Requirements

- PHP 8.2 or higher
- Composer

### Steps

1. Clone the repository and go into the folder:

   ```bash
   git clone https://github.com/Nate-Brubaker/Laravel-Task-Manager-Application.git
   cd Laravel-Task-Manager-Application
   ```

2. Install the PHP dependencies:

   ```bash
   composer install
   ```

3. Create your environment file and app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

4. Create the SQLite database file and the tables:

   ```bash
   php -r "touch('database/database.sqlite');"
   php artisan migrate
   ```

5. Start the server:

   ```bash
   php artisan serve
   ```

6. Open http://127.0.0.1:8000 in your browser.

### Running the tests

```bash
php artisan test
```

## Bonus features

- **Pagination:** the task list shows 10 tasks per page, using `paginate(10)` in the controller and Bootstrap 4 page links (`$tasks->links('pagination::bootstrap-4')`) in the view.

### Extras beyond the brief

- One-click button to switch a task between Pending and Completed, without opening the edit form
- Success messages after creating, updating, deleting and changing status
- A message when there are no tasks yet
