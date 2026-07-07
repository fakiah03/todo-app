# To-Do List Web Application

A full-stack, production-ready To-Do List application built with HTML5, CSS3, Vanilla JS, PHP 8+, and MySQL.

## Features
- User Authentication (Register, Login, Logout)
- Create, Read, Update, Delete (CRUD) Tasks
- Filter tasks by status, priority, and date
- Search tasks
- Responsive Design & Dark Mode
- AJAX-based interactions

## Setup Instructions for Laragon
1. Ensure this folder (`todo-app`) is placed in your Laragon `www` root (or configure Laragon to serve it).
2. Open Laragon, start Apache and MySQL.
3. Open a database manager (HeidiSQL, phpMyAdmin) or Laragon's terminal and import `database.sql`.
4. Update `config/database.php` if your MySQL root password is not empty.
5. Access the app at `http://localhost/todo-app` in your browser.
