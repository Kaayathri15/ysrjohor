# Admin Layout Components

This directory contains the modular components for the admin dashboard layout.

## Structure

```
resources/views/layouts/components/admin/
├── README.md                 # This documentation file
├── main-layout.blade.php     # Complete admin layout with all components
├── auth-layout.blade.php     # Authentication pages layout (login, register, etc.)
├── minimal-layout.blade.php  # Minimal layout with sidebar and header only
├── header.blade.php          # Admin header component
├── footer.blade.php          # Admin footer component
└── sidebar.blade.php         # Admin sidebar component
```

## Components

### Main Layout (`main-layout.blade.php`)
- Complete admin dashboard layout
- Includes sidebar, header, footer, and content area
- Used for main admin pages like dashboard, user management, etc.

### Auth Layout (`auth-layout.blade.php`)
- Clean layout for authentication pages
- No sidebar or complex navigation
- Used for login, register, password reset pages

### Minimal Layout (`minimal-layout.blade.php`)
- Simplified layout with sidebar and header
- No footer
- Used for simple admin pages that don't need full layout

### Header Component (`header.blade.php`)
- Admin navigation header
- Includes user profile dropdown, notifications, etc.
- Responsive design

### Footer Component (`footer.blade.php`)
- Admin footer with branding
- Simple and clean design

### Sidebar Component (`sidebar.blade.php`)
- Admin navigation sidebar
- Includes menu items and logout functionality
- Responsive with mobile support

## Usage

### Using Main Layout
```php
@extends('layouts.components.admin.main-layout')

@section('title', 'Page Title')
@section('description', 'Page Description')

@section('content')
    <!-- Your page content here -->
@endsection
```

### Using Auth Layout
```php
@extends('layouts.components.admin.auth-layout')

@section('title', 'Login')
@section('description', 'Admin Login')

@section('content')
    <!-- Your auth content here -->
@endsection
```

### Using Minimal Layout
```php
@extends('layouts.components.admin.minimal-layout')

@section('title', 'Simple Page')
@section('description', 'Simple Admin Page')

@section('content')
    <!-- Your simple content here -->
@endsection
```

## Benefits

1. **Modularity**: Each component can be modified independently
2. **Reusability**: Components can be used across different layouts
3. **Maintainability**: Easier to maintain and update specific parts
4. **Flexibility**: Easy to create new layout variations
5. **Organization**: Clear separation of concerns

## Customization

Each component can be customized by:
1. Modifying the individual component files
2. Creating new layout variations
3. Adding new components as needed
4. Overriding specific sections in child templates

## Dependencies

- `layouts/sections/styles` - CSS styles
- `layouts/sections/scripts` - JavaScript files
- `layouts/sections/scriptsIncludes` - Script includes
- `layouts/sections/menu/submenu` - Submenu component
- `layouts/sections/navbar/navbar-partial` - Navbar partial
- `_partials/macros` - Logo macros
