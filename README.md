# Task Manager

A task management web application built with Laravel. It allows users to organize projects, assign tasks, track progress, and manage task categories through tags.

## Features

### Authentication
- User registration, login, and logout.
- Password confirmation and validation.
- Optional UAE phone number (`05XXXXXXXX`).
- Automatic login after registration.

### Dashboard
- Display the number of projects owned by the authenticated user.
- Display assigned task count.
- Display open assigned task count.

### Project Management
- Create, view, edit, and delete projects.
- Project ownership and authorization.
- Project deadlines.
- Paginated project listing.
- Task counts and completed task counts.

### Task Management
- Create, view, edit, and delete tasks.
- Assign tasks to users.
- Set task status: `todo`, `in_progress`, or `done`.
- Set task priority: `low`, `medium`, or `high`.
- Set due dates and descriptions.
- Attach multiple tags to tasks.
- Soft deletion of tasks.
- Paginated task listings.

### My Tasks
- View tasks assigned to the authenticated user.
- Search tasks by title.
- Filter tasks by status and priority.
- Combine multiple filters.

### Authorization
- Project owners can manage their projects and tasks.
- Assigned users can view their assigned tasks and update their status.
- Users cannot edit or delete tasks owned by another project owner.
- Scoped nested route model binding protects project-task relationships.

### Tag Management
- Create, view, edit, and delete tags.
- Prevent duplicate tag names.
- Display the number of tasks associated with each tag.
- When a tag is deleted, its associated records in the `tag_task` pivot table are automatically deleted through cascading foreign keys.
- Deleting a tag does not delete the tasks associated with it.

## Technologies Used

- PHP 8.2
- Laravel 12
- MySQL
- Blade
- Tailwind CSS
- Alpine.js
- Laravel Breeze
- Eloquent ORM
- PHPUnit

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL
- XAMPP or another PHP development environment

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd task-manager
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create environment configuration

```bash
cp .env.example .env
```

On Windows PowerShell, you can use:

```powershell
Copy-Item .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Configure the database

Create a MySQL database named:

```