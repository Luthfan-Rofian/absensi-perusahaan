# Laravel Boost Guidelines – PresensiPro

## Project Overview

This repository contains **PresensiPro**, an enterprise Employee Attendance & Workforce Management System built with Laravel 13 and PHP 8.3.

The application includes:

- Multi-role access control.
- Employee management.
- Selfie attendance using Browser Camera API.
- GPS Geofencing and interactive maps.
- Shift scheduling and attendance calculations.
- Leave, permission, and sick management.
- Overtime management.
- Executive reporting and analytics.
- Company and branch management.
- Security audit logs.
- Backup and restore management.

## 1. Technology Stack

- PHP 8.3
- Laravel 13
- MySQL / SQLite
- Composer
- Node.js and NPM
- JavaScript
- Leaflet.js
- OpenStreetMap

**Version restrictions:**

- PHP 8.3 is the target PHP runtime.
- Laravel 13 is the required framework version.
- Do not upgrade PHP, Laravel, or major dependencies without explicit approval.
- Do not automatically install PHP 8.5.

## 2. Prerequisites

Before working on the application, verify:

```bash
php -v
composer -V
node -v
npm -v
```

If PHP or Composer is unavailable:

1. Identify the operating system.
2. Explain the missing prerequisites.
3. Ask permission before installing or modifying the development environment.
4. Use PHP 8.3-compatible installation instructions.

After installation, ask the user to restart the terminal if required.

## 3. Laravel Boost Setup

Install Laravel Boost from the application root if it has not already been installed:

```bash
composer require laravel/boost --dev
php artisan boost:install
```

After installation:

1. Read `AGENTS.md` again.
2. Follow the generated Laravel Boost guidelines.
3. Inspect the existing project structure.
4. Review the existing implementation.
5. Continue with the original development request.

Do not reinstall Laravel Boost unnecessarily.

## 4. Mandatory Development Workflow

Before modifying any application code:

1. Understand the user's requirements.
2. Audit the existing project.
3. Inspect relevant files and dependencies.
4. Identify existing functionality.
5. Identify potential conflicts and duplicated features.
6. Prepare an implementation plan.
7. Implement changes carefully.
8. Run relevant tests.
9. Verify existing functionality.
10. Report all changes and test results.

**Important:** Never implement a replacement module without first checking whether an equivalent feature already exists.

## 5. Architecture & Code Quality

- Follow Laravel 13 conventions.
- Use MVC architecture appropriately.
- Maintain separation of concerns.
- Use reusable services for complex business logic.
- Keep controllers clean and maintainable.
- Use Form Requests for complex validation.
- Use database transactions for critical operations.
- Implement proper exception handling.
- Avoid unnecessary dependencies.
- Maintain consistent naming conventions.

## 6. Multi-Role & Access Control

Preserve the existing role structure:

| Role | Responsibility |
|---|---|
| Super Admin | Full system administration |
| Admin HR | Employee and attendance management |
| Manager | Team monitoring and approval |
| Karyawan | Employee self-service |

Security requirements:

- Apply authorization to every protected operation.
- Prevent privilege escalation.
- Prevent unauthorized access to employee records.
- Validate role permissions on the server.
- Never rely exclusively on frontend visibility restrictions.

## 7. Attendance & Selfie Verification

Preserve existing attendance functionality.

Requirements:

- Support check-in and check-out.
- Validate attendance timestamps server-side.
- Preserve selfie documentation.
- Apply secure image upload validation.
- Maintain watermark information.
- Prevent duplicate attendance submissions.
- Protect attendance records from unauthorized modification.

Do not claim that selfie capture alone guarantees identity verification.

## 8. GPS Geofencing

Maintain the existing GPS validation system.

Requirements:

- Use Latitude and Longitude.
- Use Haversine distance calculation.
- Apply configured office radius.
- Support multiple office branches.
- Maintain Strict GPS and Flexible GPS policies.
- Support WFH and official business travel.
- Validate submitted coordinates server-side.

**Security note:** Browser-based GPS cannot guarantee absolute protection against GPS spoofing. Additional verification mechanisms may be required.

## 9. Shift & Attendance Calculation

Preserve the existing calculation logic.

Support:

- Morning, afternoon, and night shifts.
- Shift start and end times.
- Late arrival calculations.
- Attendance tolerance.
- Early departure calculations.
- Effective working hours.
- Cross-midnight shifts.

Ensure calculations remain accurate when shifts cross calendar dates.

## 10. Leave & Overtime Management

Maintain existing approval workflows.

Leave categories:

- Annual Leave.
- Sick Leave.
- Emergency Permission.
- WFH.
- Official Business Travel.

Requirements:

- Validate leave quotas.
- Support document attachments.
- Maintain approval history.
- Record approval and rejection notes.
- Synchronize approved requests with attendance records.

Overtime requirements:

- Start and end time.
- Duration calculation.
- Work description.
- Supervisor approval.
- Approval history.

## 11. Database Management

- Inspect existing migrations before creating new ones.
- Preserve existing database structures where possible.
- Avoid destructive migrations.
- Never execute `migrate:fresh` against production.
- Never delete existing employee or attendance data without authorization.
- Maintain compatibility with the supported database drivers.
- Use transactions for important database operations.

## 12. Backup & Restore Security

Preserve the existing backup and restoration functionality.

Requirements:

- Validate ZIP archives before extraction.
- Prevent ZIP path traversal.
- Validate backup manifests.
- Create automatic pre-restore backups.
- Protect database integrity.
- Restore media files safely.
- Handle SQLite and MySQL appropriately.
- Prevent unauthorized backup downloads.
- Never overwrite production data without explicit authorization.

## 13. Frontend & UI/UX

Maintain a professional enterprise interface.

Requirements:

- Responsive desktop, tablet, and mobile layouts.
- Consistent design system.
- Clear navigation for every role.
- Accessible forms and controls.
- Proper loading and error states.
- Consistent dashboard components.
- Proper dark-mode support if implemented.
- Avoid unnecessary custom CSS duplication.

Do not redesign existing interfaces unnecessarily.

## 14. Security & Data Protection

Apply security best practices:

- CSRF protection.
- Password hashing.
- Server-side validation.
- Secure file uploads.
- Authentication and authorization.
- Rate limiting where appropriate.
- Secure session management.
- Audit logging.
- Protection against SQL injection.
- Protection against XSS.
- Protection against IDOR.
- Secure environment configuration.

Never expose:

- `.env` contents.
- Application keys.
- Database credentials.
- Production backups.
- Private employee information.

## 15. Testing & Quality Assurance

After implementing changes, run relevant tests:

```bash
php artisan test
```

Clear cached configuration when appropriate:

```bash
php artisan optimize:clear
```

For frontend changes:

```bash
npm run build
```

Verify:

- No unexpected application errors.
- No broken routes.
- No authorization regressions.
- No database inconsistencies.
- No broken existing features.
- No responsive layout regressions.

Do not report successful testing unless the commands have actually been executed.

## 16. Deployment Rules

- Preserve production environment configuration.
- Never include `.env` in deployment archives.
- Never include database backups containing production data in public repositories.
- Do not overwrite production files without authorization.
- Preserve existing storage files.
- Verify dependencies before deployment.
- Keep deployment archives clean and organized.

## 17. Strict Development Restrictions

The AI coding agent MUST NOT:

- Upgrade Laravel without approval.
- Upgrade PHP without approval.
- Replace the application architecture without justification.
- Delete existing functionality without approval.
- Duplicate existing modules.
- Reset production databases.
- Expose sensitive information.
- Modify production data without authorization.
- Install unnecessary packages.
- Claim untested features are fully functional.
- Ignore existing Laravel Boost instructions.

## 18. Final Development Report

After completing each development task, provide:

1. Summary of implemented changes.
2. List of modified and created files.
3. Database migrations and changes.
4. New dependencies, if any.
5. Testing results.
6. Known limitations.
7. Deployment instructions, if necessary.

## Primary Objective

Maintain PresensiPro as a secure, stable, scalable, maintainable, and professional enterprise attendance management platform.

**Preserve existing functionality first. Improve the architecture carefully. Test every important change before declaring it complete.**
