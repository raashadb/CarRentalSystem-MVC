# Car Rental System (MVC)

A PHP web application for car rental management using MVC architecture.

## Description

A complete car rental platform with user registration, car browsing, booking management, and admin controls. Built using the Model-View-Controller pattern for clean separation of concerns.

## Features

- **User Management** - Registration, login, profiles
- **Car Catalog** - Browse and view car details
- **Booking System** - Reserve and manage rentals
- **Admin Panel** - Add/edit cars, manage listings
- **MVC Architecture** - Clean code organization

## Pages

- Homepage with featured cars
- Car details and booking
- User registration and login
- User profile management
- Admin car management

## Project Structure

```
├── index.php        - Application entry point
├── controllers/     - Business logic
│   ├── BookingController.php
│   ├── CarController.php
│   └── UserController.php
├── views/           - Page templates
│   ├── homepage.php
│   ├── car_details.php
│   ├── login.php
│   └── ...
├── config/          - Configuration files
└── assets/          - CSS, images
```

## Usage

```bash
# Requires PHP and web server
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

## Files

- `index.php` - Main router and entry point
- `controllers/` - Request handlers
- `views/` - PHP templates
- `config/` - Database and app config
- `assets/` - Static files