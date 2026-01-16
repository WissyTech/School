# School Management System

A comprehensive Laravel-based school management system with support for multiple schools, students, teachers, academic sessions, results, attendance, and fee management.

## Features

### Core Features
- **Multi-Tenant Architecture**: Support for multiple schools with subdomains
- **User Roles**: Admin, Teacher, Student, and Parent roles with role-based access control
- **Academic Management**:
  - Academic sessions and terms management
  - Class and subject management
  - Student enrollment and tracking
  - Teacher assignment to classes and subjects

- **Academic Records**:
  - Student results management with grading system
  - Attendance tracking by class and term
  - Report card generation

- **Fee Management**:
  - Bulk fee creation for students/classes
  - Fee payment recording and tracking
  - Outstanding balance calculations

- **Announcements**: School announcements management and publishing

### Dashboard Views
- **Admin Dashboard**: Overview of students, teachers, classes, and fee status
- **Student Dashboard**: Personal results, attendance, and fee information
- **Parent Dashboard**: Monitor children's academic progress and fee status

## Requirements

- PHP 8.2+
- Laravel 12
- MySQL/MariaDB
- Node.js & npm (for frontend assets)
- Composer

## Installation

### 1. Clone & Setup
```bash
cd /path/to/project
composer install
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Configure `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scolarstica
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 4. Build Assets
```bash
npm run build
# or for development
npm run dev
```

### 5. Start Development Server
```bash
php artisan serve
```

## Default Credentials

After running the seeder:
- **Email**: admin@demoschool.com
- **Password**: password
- **Role**: Admin

## Usage

### Admin Panel
1. Login with admin credentials at `/login`
2. Access admin dashboard at `/admin/dashboard`
3. Manage:
   - Students: `/admin/students`
   - Teachers: `/admin/teachers`
   - Classes: `/admin/classes`
   - Subjects: `/admin/subjects`
   - Academic Sessions: `/admin/sessions`
   - Results: `/admin/results`
   - Attendance: `/admin/attendance`
   - Fees: `/admin/fees`
   - Announcements: `/admin/announcements`

### Student Portal
- Login with student credentials
- Access dashboard at `/student/dashboard`
- View results, attendance, and fees

### Parent Portal
- Login with parent credentials
- Access dashboard at `/parent/dashboard`
- Monitor children's academic progress

## API Routes

All controllers have RESTful endpoints available:

### Students
- `GET /admin/students` - List all students
- `POST /admin/students` - Create new student
- `GET /admin/students/{student}` - View student details
- `PUT /admin/students/{student}` - Update student
- `DELETE /admin/students/{student}` - Delete student

### Teachers
- `GET /admin/teachers` - List all teachers
- `POST /admin/teachers` - Create new teacher
- `GET /admin/teachers/{teacher}` - View teacher details
- `PUT /admin/teachers/{teacher}` - Update teacher
- `DELETE /admin/teachers/{teacher}` - Delete teacher

### Results
- `GET /admin/results` - List results
- `POST /admin/results/upload` - Upload results
- `POST /admin/results/{result}/approve` - Approve result

### Fees
- `GET /admin/fees` - List fees
- `POST /admin/fees/bulk-create` - Create fees for multiple students
- `POST /admin/fees/{fee}/payment` - Record payment

## Project Structure

```
app/
  Http/
    Controllers/
      Admin/          # Admin CRUD operations
      Student/        # Student portals
      Parent/         # Parent portals
      Auth/          # Authentication
    Middleware/       # Custom middleware for roles/school context
  Models/            # Eloquent models for database entities
database/
  migrations/        # Database schema
  seeders/          # Initial data population
resources/
  views/
    admin/          # Admin panel views
    student/        # Student dashboard views
    parent/         # Parent dashboard views
    auth/           # Authentication views
routes/
  web.php           # Web routes
```

## Database Schema

### Core Tables
- `schools` - School information
- `users` - System users with roles
- `students` - Student records
- `teachers` - Teacher records
- `parent_models` - Parent information

### Academic Tables
- `academic_sessions` - Academic year periods
- `terms` - Academic terms
- `classes` - School classes
- `subjects` - Academic subjects

### Academic Records
- `results` - Student results/grades
- `attendance` - Student attendance
- `class_subject_teacher` - Class subject assignments

### Finance Tables
- `fees` - Student fee records
- `fee_payments` - Fee payment transactions

### Communication
- `announcements` - School announcements

## Middleware

- `SchoolMiddleware` - Identifies school from subdomain/domain
- `RoleMiddleware` - Enforces role-based access control

## Key Features to Implement Next

1. **API Authentication** - Implement Passport/Sanctum for API access
2. **SMS/Email Notifications** - Integrate with notification services
3. **Advanced Reports** - Generate detailed academic and financial reports
4. **Document Management** - Store and manage school documents
5. **Events Calendar** - School events and holidays management
6. **Online Payments** - Integrate payment gateways for fees
7. **Mobile App** - React Native/Flutter mobile application
8. **Advanced Analytics** - Student performance analytics and predictions

## Support & Troubleshooting

### Common Issues

**Q: Cannot access school dashboard**
- Ensure school record exists in database
- Check subdomain/domain configuration in `.env`

**Q: Views not rendering correctly**
- Run `npm run build` to compile assets
- Clear cache: `php artisan cache:clear`

**Q: Role-based access denied**
- Verify user role in database
- Check middleware configuration in `bootstrap/app.php`

## Contributing

1. Create feature branch
2. Make changes
3. Submit pull request

## License

MIT License

## Support

For issues and questions, please contact: support@scolarstica.com
