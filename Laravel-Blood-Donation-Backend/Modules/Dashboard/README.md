# Dashboard Module

A smart dashboard module with authentication system using Bootstrap 5.

## Features

-  **Authentication System**: Login, Register, and Logout functionality
-  **Beautiful Bootstrap 5 UI**: Modern, responsive design with gradients and animations
-  **Dashboard**: Interactive dashboard with statistics cards and recent activity
-  **Secure**: Built-in Laravel authentication middleware
-  **Responsive**: Mobile-friendly design

## Routes

### Public Routes
- `GET /login` - Show login form
- `POST /login` - Handle login
- `GET /register` - Show registration form
- `POST /register` - Handle registration

### Authenticated Routes
- `GET /dashboard` - Show dashboard (requires authentication)
- `POST /logout` - Handle logout

## Usage

### Access the Dashboard

1. Start your Laravel server
2. Navigate to `http://yourdomain/login` to access the login page
3. Create an account or login with existing credentials
4. Access the dashboard at `http://yourdomain/dashboard`

### Module Structure

```
Modules/Dashboard/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php      # Handles authentication
│   │       └── DashboardController.php # Handles dashboard display
│   └── Providers/
│       ├── DashboardServiceProvider.php
│       └── RouteServiceProvider.php
├── resources/
│   ├── assets/
│   │   ├── js/
│   │   └── sass/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── components/
│       │   └── layouts/
│       │       └── master.blade.php
│       └── index.blade.php
├── routes/
│   ├── api.php
│   └── web.php
└── config/
    └── config.php
```

## Customization

### Changing Colors

Edit the CSS variables in `resources/views/index.blade.php`:
```css
:root {
    --primary-color: #6c63ff;
    --secondary-color: #f093fb;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
}
```

### Adding New Menu Items

Edit `resources/views/index.blade.php` and add new items to the sidebar menu.

## Authentication

The module uses Laravel's built-in authentication system. Users need to be registered before accessing the dashboard.

## License

This module is part of the Blood Donation application.

