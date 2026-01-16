# Scolarstica - School Management System

The **complete, modern, and affordable** school management system for African schools.

![Scolarstica](https://img.shields.io/badge/Status-Production%20Ready-brightgreen?style=flat-square) ![Laravel](https://img.shields.io/badge/Laravel-12.0-red?style=flat-square) ![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue?style=flat-square) ![License](https://img.shields.io/badge/License-Proprietary-orange?style=flat-square)

---

## 📖 Table of Contents

1. [Overview](#overview)
2. [Key Features](#key-features)
3. [Pricing](#pricing)
4. [Quick Start](#quick-start)
5. [System Requirements](#system-requirements)
6. [Installation](#installation)
7. [Configuration](#configuration)
8. [Usage](#usage)
9. [Architecture](#architecture)
10. [Support](#support)

---

## 🎯 Overview

Scolarstica is a **comprehensive, web-based school management system** designed specifically for African schools. It streamlines administrative tasks, improves communication, and enhances educational outcomes through:

- **Student Management**: Complete student records with parent links
- **Academic Operations**: Results, attendance, fees, classes, subjects
- **User-Friendly Interface**: Intuitive design for all user roles
- **Multi-Tenancy**: Manage multiple schools from one installation
- **Affordable Pricing**: Plans starting at ₦150,000/year
- **Beautiful Design**: Modern, animated UI with Tailwind CSS
- **Mobile Responsive**: Works on all devices

### Perfect For:
- ✓ Private schools and academies
- ✓ Government institutions
- ✓ International schools
- ✓ Vocational training centers
- ✓ Educational management consultants

---

## ✨ Key Features

### 🏫 Multi-Tenancy
- Run unlimited schools from one installation
- Complete data isolation between schools
- Subdomain routing (demo.scolarstica.com)
- Custom domain support

### 👥 User Management
- **Admin**: Full school management
- **Teachers**: Class and results management
- **Students**: View results, attendance, fees
- **Parents**: Monitor children's progress
- **Complete RBAC**: Role-based access control

### 📚 Academic Management
- Academic sessions and terms
- Classes with multiple sections
- Subject management and assignment
- Results management with auto-grading
- Daily attendance tracking
- Performance analytics

### 💰 Financial Management
- Fee definition and assignment
- Payment tracking
- Outstanding fees reporting
- Multiple payment methods
- Automated reminders (when configured)

### 📢 Communication
- School announcements
- Class updates
- Email notifications
- Parent portal for children's progress

### 🎨 Website Customization
- 3 pre-built templates
- Custom color branding
- Logo upload
- Information sections
- School-specific contact info

### 📊 Reporting
- Academic performance reports
- Financial reports
- Attendance reports
- Export to PDF/Excel

### 🔒 Security
- Role-based access control
- Multi-tenancy data isolation
- Secure password hashing
- Session management
- Soft delete audit trail

---

## 💳 Pricing

| Feature | Basic | Standard | Premium |
|---------|-------|----------|---------|
| **Annual Price** | ₦150,000 | ₦300,000 | ₦500,000+ |
| **Max Students** | 200 | 1,000 | 10,000 |
| **Max Teachers** | 20 | 100 | 500 |
| **Max Classes** | 10 | 50 | 200 |
| **Student Management** | ✓ | ✓ | ✓ |
| **Results Management** | ✓ | ✓ | ✓ |
| **Attendance Tracking** | ✓ | ✓ | ✓ |
| **Fee Management** | ✓ | ✓ | ✓ |
| **Basic Reports** | ✓ | ✓ | ✓ |
| **Advanced Reports** | ✗ | ✓ | ✓ |
| **Custom Branding** | ✗ | ✓ | ✓ |
| **API Access** | ✗ | ✓ | ✓ |
| **Mobile App** | ✗ | ✗ | ✓ |
| **Priority Support** | ✗ | ✓ | ✓ |
| **Custom Integration** | ✗ | ✗ | ✓ |
| **Dedicated Manager** | ✗ | ✗ | ✓ |

---

## 🚀 Quick Start

### 30-Second Installation

```bash
# 1. Navigate to project
cd /path/to/scolarstica

# 2. Run setup wizard
php artisan scolarstica:setup

# 3. Start the app
php artisan serve

# 4. Visit in browser
# http://localhost:8000
```

### First Login
- **Email**: admin@demoschool.com
- **Password**: password

For detailed instructions, see **[QUICKSTART.md](QUICKSTART.md)**

---

## 🖥️ System Requirements

### Minimum
- PHP 8.2 or higher
- MySQL 8.0+ or MariaDB 10.3+
- 100MB disk space
- 256MB RAM

### Recommended
- PHP 8.3+
- MySQL 8.0.30+ or MariaDB 10.6+
- 1GB disk space
- 512MB RAM
- SSD storage

### Software
- Composer 2.0+
- Node.js 18+ (for asset compilation)
- npm 9+

### Hosting
- Apache 2.4+ or Nginx 1.20+
- PHP-FPM (recommended) or mod_php
- SSL certificate (required for production)

---

## 📦 Installation

### Step 1: Clone Project
```bash
# Using Git
git clone https://github.com/yourorg/scolarstica.git
cd scolarstica

# Or extract ZIP file
unzip scolarstica.zip
cd scolarstica
```

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Database
```bash
# Edit .env with database credentials
DB_DATABASE=scolarstica
DB_USERNAME=root
DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed
```

### Step 5: Build Assets
```bash
npm run build

# Or for development
npm run dev
```

### Step 6: Start Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

For detailed steps, see **[QUICKSTART.md](QUICKSTART.md)**

---

## ⚙️ Configuration

### Environment Variables (.env)

```ini
# Application
APP_NAME=Scolarstica
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scolarstica
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@scolarstica.com

# Payment (Optional)
PAYSTACK_PUBLIC_KEY=your_public_key
PAYSTACK_SECRET_KEY=your_secret_key
```

### Multi-Tenancy Setup

#### Local Development
Edit `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1 localhost
127.0.0.1 demo.localhost
127.0.0.1 school1.localhost
```

Then access: `http://demo.localhost:8000`

#### Production
Configure DNS:
```
*.yourdomain.com     A    your.server.ip
yourdomain.com       A    your.server.ip
```

---

## 📖 Usage

### Admin Dashboard
```
Login → /school/login
Dashboard → /admin/dashboard
```

**Common Tasks:**
- Add Academic Session: `Sessions → Add New`
- Create Class: `Classes → Add New`
- Register Student: `Students → Add New`
- Record Attendance: `Attendance → Record`
- Enter Results: `Results → Upload`
- Manage Fees: `Fees → Add New`
- Publish Announcement: `Announcements → Create`

### School Website
```
Landing Page: http://localhost:8000
Pricing: http://localhost:8000/pricing
Features: http://localhost:8000/features
Setup: http://localhost:8000/get-started
```

### Student Portal (After Registration)
```
Login: http://school.localhost:8000/student/login
Dashboard: View results, attendance, fees
```

### Parent Portal (After Registration)
```
Login: http://school.localhost:8000/parent/login
Dashboard: Monitor children's progress
```

---

## 🏗️ Architecture

### Project Structure
```
scolarstica/
├── app/
│   ├── Http/Controllers/       # Application logic
│   ├── Models/                 # Database models
│   ├── Policies/               # Authorization
│   └── Console/Commands/       # CLI commands
├── database/
│   ├── migrations/             # Database schema
│   └── seeders/                # Sample data
├── resources/
│   ├── views/                  # Blade templates
│   ├── css/                    # Stylesheets
│   └── js/                     # JavaScript
├── routes/
│   └── web.php                 # URL routes
├── tests/                      # Test cases
└── public/
    └── index.php               # Entry point
```

### Database Design
- **Multi-Tenancy**: school_id on all tables
- **Relationships**: Full foreign key constraints
- **Soft Deletes**: Data retention and recovery
- **Timestamps**: created_at, updated_at tracking

### Key Models
```
School
├── Users (admin, teacher, student, parent)
├── AcademicSessions
│   └── Terms
│       ├── Classes
│       │   ├── Students
│       │   └── Subjects
│       │       └── Teachers
│       ├── Attendance
│       ├── Results
│       └── Fees
├── Parents
│   └── ParentStudent (many-to-many)
├── Announcements
├── SubscriptionPlans
├── SchoolTemplates
└── SchoolRegistrations
```

### API Architecture (Premium Plan)
```
/api/
├── /schools
├── /students
├── /teachers
├── /classes
├── /subjects
├── /results
├── /attendance
└── /fees
```

All endpoints include:
- Authentication via API key
- Pagination
- Filtering
- Error handling
- Rate limiting

---

## 🔒 Security

### Best Practices Implemented
- ✓ Password hashing (Bcrypt)
- ✓ CSRF protection
- ✓ SQL injection prevention (prepared statements)
- ✓ XSS protection (Blade escaping)
- ✓ Role-based access control
- ✓ Multi-tenancy isolation
- ✓ Soft delete audit trail

### Securing Your Installation
1. Change default admin password
2. Use strong database password
3. Enable HTTPS/SSL in production
4. Set `APP_DEBUG=false` in production
5. Keep Laravel packages updated
6. Regular database backups
7. Monitor logs for suspicious activity

---

## 📱 Support & Documentation

### Documentation Files
- **[QUICKSTART.md](QUICKSTART.md)** - Get started in 5 minutes
- **[FEATURES.md](FEATURES.md)** - Complete feature list
- **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)** - API reference
- **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Detailed setup
- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Production deployment

### Getting Help
- Check documentation files
- Review Laravel logs: `storage/logs/laravel.log`
- Consult [Laravel Documentation](https://laravel.com/docs)
- Contact: support@scolarstica.com

### Common Issues

**Can't login?**
- Ensure migrations ran: `php artisan migrate`
- Seed data: `php artisan db:seed`
- Check user role: must be 'admin'

**CSS/JS not loading?**
- Build assets: `npm run build`
- Clear cache: `php artisan cache:clear`
- Create storage link: `php artisan storage:link`

**Database error?**
- Check credentials in `.env`
- Ensure MySQL is running
- Create database: `mysql -u root -e "CREATE DATABASE scolarstica;"`

---

## 📈 Roadmap

### Q1 2024 ✓
- Landing page and pricing
- School setup wizard
- Admin dashboard
- Student/parent management

### Q2 2024
- Mobile app (iOS/Android)
- Advanced reporting
- API endpoints
- Parent-teacher portal

### Q3 2024
- LMS integration
- Video conferencing
- AI analytics
- Multi-language support

### Q4 2024
- Certification system
- Advanced webhooks
- White label options
- Premium support features

---

## 📄 License

Proprietary - All Rights Reserved

This software is proprietary and confidential. Unauthorized copying, modification, or distribution is prohibited.

---

## 👥 Contributors

- Development Team
- QA & Testing
- Community Feedback

---

## 🎉 Get Started Today!

**[Start Your Free Trial →](http://localhost:8000)**

Visit the landing page and explore Scolarstica. Choose your plan, set up your school, and start managing like a pro.

### What You'll Get:
- ✓ Complete school management system
- ✓ Beautiful, modern interface
- ✓ Affordable pricing
- ✓ Responsive design
- ✓ Multi-tenancy support
- ✓ Dedicated support

**Questions?** Email us at support@scolarstica.com

---

<div align="center">

**Made with ❤️ for African Schools**

[Website](https://scolarstica.com) • [Documentation](QUICKSTART.md) • [Support](mailto:support@scolarstica.com)

© 2024 Scolarstica. All rights reserved.

</div>
