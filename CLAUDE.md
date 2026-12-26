# PresensiPro – AI Coding Agent Guidelines

## Project Overview

This repository contains **PresensiPro**, an enterprise-oriented Employee Attendance and Workforce Management System built using Laravel 13 and PHP 8.3.

The application provides employee attendance, GPS geofencing, selfie verification, shift scheduling, leave management, overtime management, reporting, company configuration, and backup & restore functionality.

## Technology Requirements

- PHP 8.3
- Laravel 13
- Composer
- MySQL / SQLite
- Node.js and NPM
- JavaScript
- Leaflet.js
- OpenStreetMap

**Important:** PHP 8.3 is the target runtime. Do not automatically upgrade the PHP requirement or Laravel version without explicit approval.

## Prerequisites

Before making application changes, verify the development environment:

```bash
php -v
composer -V
node -v
npm -v
```

Ensure PHP 8.3 and Composer are available.

If prerequisites are missing, explain the requirements and request permission before installing or modifying the environment.

Do not automatically install PHP 8.5 or upgrade the existing PHP runtime.

## Laravel Boost Setup

Install Laravel Boost from the application root if it is not already installed:

```bash
composer require laravel/boost --dev
php artisan boost:install
```

After installation:

1. Read the generated `AGENTS.md` again.
2. Follow the application-specific Laravel Boost guidelines.
3. Inspect the existing project structure.
4. Understand the current implementation before modifying anything.

Do not reinstall Boost unnecessarily.

## Development Rules

### 1. Project Inspection

Before implementing any feature:

- Inspect the existing application structure.
- Review relevant controllers, models, migrations, routes, services, and views.
- Identify existing functionality.
- Avoid duplicate implementations.
- Preserve existing working features.

### 2. Code Quality

- Follow Laravel conventions and best practices.
- Use appropriate validation and authorization.
- Apply reusable services where appropriate.
- Keep controllers maintainable.
- Use database transactions for critical operations.
- Handle exceptions properly.
- Avoid unnecessary dependencies.

### 3. Security

- Protect all authenticated routes.
- Enforce Role-Based Access Control.
- Validate all user inputs server-side.
- Apply CSRF protection.
- Secure uploaded files.
- Never expose sensitive application configuration.
- Protect employee personal data and attendance records.
- Maintain audit logs for important operations.

### 4. Attendance & GPS

- Preserve existing attendance calculation logic.
- Validate attendance timestamps server-side.
- Apply the configured geofencing radius.
- Use Haversine for distance calculations.
- Do not trust browser GPS coordinates without server-side validation.
- Do not claim absolute protection against GPS spoofing.

### 5. Database Management

- Inspect existing migrations before creating new ones.
- Avoid destructive database changes.
- Preserve existing employee and attendance records.
- Never execute database reset commands against production.
- Use migrations and seeders responsibly.

### 6. Backup & Restore

- Preserve backup integrity.
- Validate ZIP archives before restoration.
- Prevent path traversal vulnerabilities.
- Create a safety backup before restoring.
- Never overwrite production data without explicit authorization.

### 7. Frontend Development

- Preserve the existing UI design system.
- Maintain responsive layouts for desktop, tablet, and mobile.
- Avoid unnecessary CSS duplication.
- Ensure interactive components work correctly.
- Maintain consistency across employee, manager, HR, and super admin interfaces.

## Testing & Verification

After implementing changes, run relevant checks:

```bash
php artisan test
```

For frontend changes:

```bash
npm run build
```

For code changes, also verify:

- No unexpected runtime errors.
- No broken routes.
- No authorization regressions.
- No database inconsistencies.
- No broken existing features.

## Important Restrictions

- Do not upgrade Laravel or PHP without approval.
- Do not remove existing features without approval.
- Do not modify production data without approval.
- Do not expose credentials or secrets.
- Do not replace existing architecture without justification.
- Do not create duplicate modules.
- Do not claim a feature is complete without testing it.

## Implementation Workflow

Every development task should follow this sequence:

1. Analyze the request.
2. Audit the existing implementation.
3. Identify affected components.
4. Prepare an implementation plan.
5. Implement the required changes.
6. Run relevant tests.
7. Verify existing functionality.
8. Report changed files, implemented features, and test results.

**Primary Objective:** Maintain PresensiPro as a stable, secure, maintainable, and scalable enterprise attendance management system.
