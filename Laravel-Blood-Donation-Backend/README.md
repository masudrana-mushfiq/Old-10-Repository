# Blood Donation Management System (Backend)

A modular Laravel-based backend system for managing blood donation activities, users, donors, blood requests, notifications, emergencies, and admin control. The system supports both web dashboard and API integration for mobile or frontend applications.

## Tech Stack

- PHP 8.3+
- Laravel 12
- Laravel Sanctum (API Authentication)
- Spatie Laravel Permission (Role & Permission System)
- Nwidart Laravel Modules (Modular Architecture)
- MySQL / SQLite
- Vite

## Project Overview

This system handles:

- User authentication (login, register, OTP, password reset)
- Donor management
- Blood request system
- Emergency blood requests
- Location system (Zila & Upazila)
- Notifications and reminders
- Admin and Super Admin control
- Organization management
- App version update system
- Chat features
- Web dashboard for admin control

## Architecture

Modules/
- User
- Donar
- Genarel
- Admin
- SuperAdmin
- Dashboard
- Reminder
- JelaAdmin
- Chat

Each module contains:
- Controllers
- Models
- Routes
- Business logic

## Authentication

Uses Laravel Sanctum:

- Token-based API authentication
- OTP verification
- Password reset system

Endpoints:
- /api/auth/login
- /api/auth/register
- /api/auth/forgot-password
- /api/auth/reset-password
- /api/auth/otp-verify

## API Structure

Versioned API:
- /api/v1/*

Includes:
- Users
- Donors
- Blood Requests
- Donations
- Notifications
- Emergencies
- Profiles
- Reminders
- App Versions

## Features

User System
- Register & login
- OTP verification
- Profile management

Donor System
- Donor CRUD
- Donation tracking
- Like & comment system

Blood Request System
- Create requests
- Forward requests
- Update status

Emergency System
- Emergency requests
- Location-based filtering

Location System
- Zila management
- Upazila management

Notification System
- User notifications
- Mark as read/unread

Reminder System
- Scheduled reminders
- Categories
- Instant reminders

Admin System
- Admin management
- Organization control

Super Admin System
- Full system control

App Version System
- Mobile app update management

## Web Dashboard

- /as-login
- /as-dashboard
- /blood-requests
- /donars
- /organizations

## Roles & Permissions

- Super Admin
- Admin
- Organization Admin
- User
- Donor

## Installation

git clone <repo-url>
cd blood-donation-backend

composer install
npm install

cp .env.example .env
php artisan key:generate

Configure DB:
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=

php artisan migrate

php artisan serve

## Development

composer run dev

## Queue System

php artisan queue:listen

## Testing

php artisan test

## Code Formatting

./vendor/bin/pint

## Notes

- Configure .env properly
- Run migrations before starting
- Sanctum required for API authentication
- Modules must be loaded properly

## Author

Laravel modular backend system for blood donation management.
