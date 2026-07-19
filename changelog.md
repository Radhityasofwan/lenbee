# Changelog

All notable changes to LMS-Mini will be documented in this file.

## [1.0.0] - 2025-08-04 - Genesis

### Added
- Multi-tenant architecture with tenant-scoped data
- Role-based access control (System Admin, Owner, Teacher, Student, Parent)
- Learning modules (Programs, Materials, Assignments)
- Schedule management for online/offline sessions
- Attendance tracking system
- Invoice and payment management
- Certificate generation system
- Activity logging
- Email notifications
- Responsive UI with TailwindCSS
- Laravel Fortify authentication
- Comprehensive seeding system
- Export functionality (Excel & PDF)
- API endpoints with Laravel Sanctum
- Modular code structure
- Comprehensive testing suite

### Features
- **Authentication**: Email/password login with automatic role-based redirection
- **Multi-tenancy**: Complete data isolation between tenants
- **Learning Management**: Programs, materials (text, PDF, video, external links), assignments
- **Assessment**: Multiple choice (auto-grading) and essay/file upload (manual grading)
- **Scheduling**: Online/offline session management with booking system
- **Financial**: Invoice generation, payment tracking, transaction management
- **Certification**: Automatic PDF certificate generation with validation codes
- **Reporting**: Comprehensive dashboards for all user roles
- **Mobile-ready**: Responsive design for all screen sizes

### Technical
- Laravel 10 framework
- MySQL database
- Blade templating with TailwindCSS
- Laravel Fortify for authentication
- Laravel Queue for background jobs
- Laravel Active Storage for file management
- Service layer architecture
- Repository pattern implementation
- Policy-based authorization
- Comprehensive form validation
- Modular folder structure

