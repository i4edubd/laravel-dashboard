# ISP Billing System - Metronic Theme

## Overview

This Laravel application provides a comprehensive ISP (Internet Service Provider) billing and customer management system built with the Metronic admin theme. It replaces the previous AdminLTE implementation with a modern, responsive interface.

## Features

### Customer Management
- **Customer List**: View all customers with search, filter, and pagination
- **Customer Details**: Complete customer information with tabbed interface
  - Account Information
  - Connection Details
  - Billing History
  - Usage Statistics
  - Support Tickets
  - Settings
- **Customer CRUD**: Create, read, update, and delete customer records
- **Status Management**: Track customer status (Active, Inactive, Suspended)

### Role-Based Dashboards

The system supports multiple user roles, each with a dedicated dashboard:

1. **Super Admin** (`/dashboard/super-admin`)
   - System-wide statistics
   - Revenue tracking
   - System health monitoring
   - Recent customers and activities

2. **Developer** (`/dashboard/developer`)
   - Development tools access
   - System configuration
   - Extends Super Admin capabilities

3. **Group Admin** (`/dashboard/group-admin`)
   - Group-level management
   - Team oversight
   - Extends Super Admin capabilities

4. **Operator** (`/dashboard/operator`)
   - Customer service interface
   - Quick actions for common tasks
   - Assigned customer management
   - Support ticket handling

5. **Suboperator** (`/dashboard/suboperator`)
   - Assist operator functions
   - Limited customer management
   - Extends Operator capabilities

6. **Manager** (`/dashboard/manager`)
   - Team performance monitoring
   - Revenue tracking
   - Approval workflows
   - Operator performance metrics

7. **Card Distributor** (`/dashboard/card-distributor`)
   - Voucher card management
   - Sales tracking
   - Card generation and distribution
   - Revenue monitoring

8. **Hotspot User** (`/dashboard/hotspot-user`)
   - Personal account portal
   - Usage monitoring
   - Payment history
   - Package information
   - Quick action links

9. **PPPoE User** (`/dashboard/pppoe-user`)
   - Similar to Hotspot User
   - PPPoE-specific features
   - Connection monitoring

## Technology Stack

- **Framework**: Laravel 8.x
- **Theme**: Metronic 8 (Bootstrap 5)
- **Frontend**: Blade Templates, Bootstrap 5
- **JavaScript**: jQuery, ApexCharts, DataTables
- **Icons**: Bootstrap Icons, Font Awesome, SVG icons

## Installation

### Prerequisites

- PHP >= 7.4
- Composer
- Node.js >= 14.x
- NPM or Yarn
- MySQL or PostgreSQL

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/i4edubd/laravel-dashboard.git
   cd laravel-dashboard
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   - Create a database
   - Update `.env` with database credentials
   ```bash
   php artisan migrate --seed
   ```

6. **Compile assets**
   ```bash
   npm run dev
   # or for production
   npm run prod
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   ```
   http://localhost:8000
   ```

## Usage

### Accessing Different Dashboards

```
Super Admin:        /dashboard/super-admin
Developer:          /dashboard/developer
Group Admin:        /dashboard/group-admin
Operator:           /dashboard/operator
Suboperator:        /dashboard/suboperator
Manager:            /dashboard/manager
Card Distributor:   /dashboard/card-distributor
Hotspot User:       /dashboard/hotspot-user
PPPoE User:         /dashboard/pppoe-user
```

### Customer Management Routes

```
List customers:     /customers
View customer:      /customers/{id}
Create customer:    /customers/create
Edit customer:      /customers/{id}/edit
Delete customer:    DELETE /customers/{id}
```

## Project Structure

```
.
├── app/
│   └── Http/
│       └── Controllers/
│           ├── CustomerController.php
│           └── DashboardController.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── metronic.blade.php
│       ├── customers/
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── dashboards/
│           ├── super-admin.blade.php
│           ├── developer.blade.php
│           ├── group-admin.blade.php
│           ├── operator.blade.php
│           ├── suboperator.blade.php
│           ├── manager.blade.php
│           ├── card-distributor.blade.php
│           ├── hotspot-user.blade.php
│           └── pppoe-user.blade.php
├── routes/
│   └── web.php
└── MIGRATION_GUIDE.md
```

## Customization

### Adding a New View

1. Create a blade file in the appropriate directory
2. Extend `layouts.metronic`:

```blade
@extends('layouts.metronic')

@php
    $pageTitle = 'Your Title';
    $pageSubtitle = 'Optional subtitle';
@endphp

@section('page-content')
    <!-- Your content -->
@endsection
```

### Adding a New Route

Add to `routes/web.php`:

```php
Route::middleware('auth')->group(function () {
    Route::get('/your-route', [YourController::class, 'method'])->name('your.route');
});
```

### Styling Guidelines

- Use Metronic's built-in utility classes
- Follow Bootstrap 5 conventions
- Use provided card components
- Maintain consistent spacing (g-5, g-xl-8)
- Use badge classes for status indicators

## Components

### Cards
```blade
<div class="card card-xl-stretch mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title">Title</h3>
    </div>
    <div class="card-body">
        Content
    </div>
</div>
```

### Tables
```blade
<table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
    <thead>
        <tr class="fw-bolder text-muted">
            <th>Column</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Data</td>
        </tr>
    </tbody>
</table>
```

### Badges
```blade
<span class="badge badge-light-success">Active</span>
<span class="badge badge-light-warning">Pending</span>
<span class="badge badge-light-danger">Suspended</span>
```

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/php-cs-fixer fix
```

### Asset Compilation
```bash
# Development with watch
npm run watch

# Production build
npm run prod
```

## Documentation

- [Migration Guide](MIGRATION_GUIDE.md) - Detailed migration documentation
- [Metronic Documentation](https://preview.keenthemes.com/metronic8/laravel/documentation)
- [Laravel Documentation](https://laravel.com/docs)

## Statistics

- **Total Blade Files**: 276
- **ISP Billing Views**: 13
- **Role-Based Dashboards**: 9
- **Customer Management Views**: 4
- **Controllers**: 2
- **Routes**: 12 dashboard routes + resource routes

## Future Enhancements

- [ ] Role-based middleware implementation
- [ ] Real-time usage monitoring
- [ ] Automated billing system
- [ ] Email/SMS notifications
- [ ] Payment gateway integration
- [ ] API for mobile applications
- [ ] Advanced analytics and reporting
- [ ] Multi-language support
- [ ] Dark mode support

## License

This project is proprietary software. See LICENSE file for details.

## Support

For support, email support@example.com or contact the development team.

## Credits

- **Theme**: Metronic by KeenThemes
- **Framework**: Laravel by Taylor Otwell
- **Development**: i4edubd Team

---

Built with ❤️ using Laravel and Metronic
