# The Deep End

![Laravel](https://img.shields.io/badge/Laravel-6-red)
![PHP](https://img.shields.io/badge/PHP-7.x-blue)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4-purple)
![License](https://img.shields.io/badge/Portfolio-Project-success)

> **Status:** ✅ Portfolio Release v1.0

The Deep End is a full-stack restaurant management system built with Laravel 6 that showcases modern CRUD application development, authentication, responsive UI design, and administrative workflows.

The application combines a polished public-facing restaurant website with a secure administrative dashboard for managing menu items, reservations, users, and customer engagement.

This project was developed as a portfolio application to demonstrate practical Laravel development skills and full-stack web application architecture.

---

# Live Demo

Live Application: https://thedeepend.sreedthecoder.com/

GitHub Repository: https://github.com/sreedartwork/the-deep-end-laravel

Manager Demo: https://thedeepend.sreedthecoder.com/login

> The demo account has limited Manager permissions for demonstration purposes.

---

## Highlights

- Full-stack Laravel 6 application
- Public-facing restaurant website
- Secure administration dashboard
- Complete CRUD functionality
- Authentication & Authorization
- Responsive design
- Custom restaurant branding
- Portfolio-quality documentation

---

# Project Overview

The Deep End simulates a real-world restaurant management system.

Visitors can browse the restaurant website, explore the menu, learn about the restaurant, reserve tables, browse current offers, and join the restaurant's club.

Administrators have access to a secure dashboard where they can manage users, food categories, menu items, reservations, and customer club memberships.

The goal of this project was to build a complete Laravel application that demonstrates practical software engineering principles while providing an engaging user experience.

---

# Features

## Public Website

- Home page
- About page
- Interactive restaurant menu
- Special offers
- Contact page
- Table reservation system
- Club membership registration
- Responsive design

---

## Administration Dashboard

- Dashboard overview
- Food Categories
- Food Items
- Reservations
- Club Members
- User Management
- Role Assignment

---

## User Management

- Create users
- Edit users
- Delete users
- Duplicate email validation
- Strong password validation
- Password confirmation
- Password visibility toggle
- Prevent administrators from deleting themselves

---

## Food Management

- Create food categories
- Edit food categories
- Delete food categories
- Create food items
- Edit food items
- Delete food items
- Featured menu items

---

## Reservation Management

- Public reservation form
- Reservation validation
- Reservation administration
- Reservation deletion

---

# Technology Stack

| Technology | Purpose |
|------------|---------|
| Laravel 6 | Backend Framework |
| PHP | Server-side Language |
| MySQL | Relational Database |
| Blade | Server-side Templating |
| Bootstrap 4 | Responsive Layout |
| Sass (SCSS) | Styling |
| JavaScript | Client-side Functionality |
| Eloquent ORM | Database Relationships |
| Git | Version Control |
| GitHub | Source Code Hosting |

---

# Architecture

The application follows Laravel's MVC architecture.

### Models

- Eloquent ORM models manage database relationships.

### Controllers

- Handle application logic and business rules.

### Views

- Blade templates generate responsive user interfaces.

### Authentication

- Laravel's built-in authentication system secures administrative functionality.

### Database

- MySQL stores users, reservations, menu items, categories, and club members.

---

# Skills Demonstrated

- MVC Architecture
- CRUD Operations
- Authentication
- Authorization
- Form Validation
- Database Design
- Responsive Web Design
- Laravel Eloquent ORM
- Blade Templating
- Git Workflow
- Application Architecture
- UI/UX Design

---

# 📸 Screenshots

## Public Website

### Home Page

![Home Page](README-assets/home-page.png)

---

### About Page

![About Page](README-assets/about-page.png)

---

### Menu

![Menu](README-assets/menu-page.png)

---

### Reservations

![Reservations](README-assets/reservations-page.png)

---

## Administration

### Dashboard

![Dashboard](README-assets/admin-dashboard.png)

---

### Food Categories

![Food Categories](README-assets/admin-food-categories.png)

---

### Food Items

![Food Items](README-assets/admin-food-items.png)

---

### Users

![Users](README-assets/admin-users.png)

---

### Reservations

![Reservations](README-assets/admin-reservations.png)

---

# Authentication

The application uses Laravel's built-in authentication system and includes:

- User registration
- User login
- Password hashing
- CSRF protection
- Server-side validation
- Role-based administration

---

# Installation

Clone the repository

```bash
git clone https://github.com/sreedartwork/the-deep-end-laravel.git
```

Navigate into the project

```bash
cd the-deep-end-laravel
```

Install PHP dependencies

```bash
composer install
```

Install JavaScript dependencies

```bash
npm install
```

Create the environment file

```bash
cp .env.example .env
```

Generate the application key

```bash
php artisan key:generate
```

Configure your database inside the `.env` file.

Run the migrations

```bash
php artisan migrate
```

Start the development server

```bash
php artisan serve
```

Visit

```
http://localhost:8000
```

---

# Project Structure

## Public Website

- Home
- About
- Menu
- Reservations
- Offers
- Contact

---

## Administration

- Dashboard
- Users
- Food Categories
- Food Items
- Reservations
- Club Members

---

# What I Learned

Building The Deep End strengthened my understanding of:

- Laravel MVC architecture
- Eloquent ORM relationships
- Authentication and authorization
- CRUD application development
- Responsive UI design
- Form validation
- Database design
- Organizing larger Laravel applications
- Building production-style portfolio applications
- Creating maintainable and scalable code

---

# Future Improvements

Potential future enhancements include:

- Online ordering
- Stripe payment integration
- Reservation calendar
- Email reservation confirmations
- Customer accounts
- Reservation status tracking
- Restaurant analytics dashboard
- Advanced search and filtering
- Image upload optimization
- API integration

---

# Author

## Sean Reed

🌐 Portfolio

https://sreedthecoder.com/home

💻 GitHub

https://github.com/sreedartwork

---

# License

This project was developed as a personal portfolio application to demonstrate full-stack Laravel development and modern web application architecture.

It is intended for educational and portfolio purposes.