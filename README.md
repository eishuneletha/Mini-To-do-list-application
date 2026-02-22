# Laravel mini to do list application

## Overview
Laravel mini to do list application is a full-stack CRUD web application built using the Laravel framework. The application allows users to create, edit, view, and delete tasks (posts), including optional image uploads. 

The project demonstrates fundamental Laravel concepts such as routing, controllers, Eloquent ORM, file storage, and form validation, alongside a responsive user interface built with Bootstrap.

---

## Features

- Create new tasks with optional image upload
- View task details
- Edit existing tasks
- Delete tasks
- Image upload and storage
- Server-side validation
- Responsive UI using Bootstrap
- Pagination

---

## Technologies Used

**Backend**
- Laravel
- PHP
- Eloquent ORM

**Frontend**
- HTML5
- Bootstrap
- Blade Templates

**Database**
- MySQL

**Tools**
- Composer
- Artisan CLI

---

## System Architecture

The application follows the MVC (Model-View-Controller) architecture:

- **Model:** Handles database logic via Eloquent
- **View:** Blade templates render responsive UI
- **Controller:** Manages business logic and request handling
- **Storage:** Handles file uploads for images

---

## Installation Guide

### Prerequisites

- PHP 8.0+
- Composer
- MySQL
- Laravel CLI (optional)
- XAMPP / WAMP / MAMP (or similar local server)

---

### Steps

1. Clone the repository "https://github.com/eishuneletha/mini-to-do-list-application.git
2. Navigate into the project directory "cd laravel-mini-to-do-list-application
3. Install dependencies
4. Copy the environment file "cp .env.example .env"
5. Generate application key "php artisan key:generate"
6. Configure database
    Open `.env` and update:
    
    DB_DATABASE=todo_list
    DB_USERNAME=root
    DB_PASSWORD=
7. Create database
    Create a new database in phpMyAdmin with the name specified above.
8. Run migrations
    php artisan migrate
9. Create storage link (for image uploads)
    php artisan storage:link
10. Run the development server
    php artisan serve
    Open in browser: http://127.0.0.1:8000


## Learning Outcomes

This project demonstrates:

- CRUD operations in Laravel
- File upload handling and storage management
- Form validation
- MVC architecture
- Database migrations
- RESTful routing

## Future Improvements

- Add authentication (Laravel Breeze / Jetstream)
- Implement search and filtering
- Add API endpoints
- Improve UI with Tailwind or modern components

## Author

Ei Shune Le Tha  
LinkedIn: https://linkedin.com/in/eishunele-tha

   









