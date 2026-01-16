# Scolarstica - Quick Start Guide

Welcome to Scolarstica, a comprehensive school management system built with Laravel. This guide will help you get started in just a few minutes.

## 🚀 Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 8.0+ or MariaDB 10.3+
- Node.js 18+ (for asset compilation)
- Git (optional)

## 📋 Installation Steps

### 1. Clone or Extract the Project

```bash
cd /path/to/scolarstica
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies

```bash
npm install
```

### 4. Create Environment File

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Edit `.env` and set your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scolarstica
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run Migrations

This creates all database tables:

```bash
php artisan migrate
```

### 8. Seed Demo Data

This populates subscription plans, templates, and demo school:

```bash
php artisan db:seed
```

### 9. Build Assets

```bash
npm run build
```

Or for development with hot reload:

```bash
npm run dev
```

### 10. Start the Application

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

---

## 🎯 First Steps After Installation

### 1. Visit Landing Page
- Navigate to `http://localhost:8000`
- You'll see the beautiful landing page with pricing tiers

### 2. Explore Pricing
- Click "View All Plans" or navigate to `/pricing`
- See detailed comparison of Basic, Standard, and Premium plans

### 3. Start School Setup
- Click "Get Started" on the landing page
- This opens the 8-step school registration flow:
  1. **Select Plan** - Choose pricing tier
  2. **Register** - Enter school and admin details
  3. **Payment** - Process payment (demo mode)
  4. **Customize** - Choose website template and colors
  5. **Complete** - See success and next steps

### 4. Login to Demo Admin Dashboard
- Use the demo credentials:
  - Email: `admin@demoschool.com`
  - Password: `password`
- Navigate to `http://demo.localhost:8000/admin/dashboard` (requires subdomain setup) or `/school/login`

---

## 📁 Project Structure

```
scolarstica/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Application logic
│   │   └── Middleware/       # Request filters
│   ├── Models/               # Database models
│   └── Policies/             # Authorization
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Sample data
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript
├── routes/
│   └── web.php              # URL routes
└── public/
    └── index.php            # Application entry
```

---

## 🔐 User Roles & Access

### Admin Dashboard
- **URL**: `/school/login` → Dashboard
- **Features**: Complete school management
- **Demo**: admin@demoschool.com / password

### Student Portal
- **URL**: `/student/login` (coming soon)
- **Features**: View results, attendance, fees
- **Access**: After admin creates student record

### Parent Portal
- **URL**: `/parent/login` (coming soon)
- **Features**: Monitor children's progress
- **Access**: After admin adds parent

### Teacher Portal
- **URL**: `/teacher/login` (coming soon)
- **Features**: Manage classes, record attendance, enter results
- **Access**: After admin creates teacher record

---

## 🎨 Subscription Plans

### Basic - ₦150,000/year
- Up to 200 students
- 20 teachers
- 10 classes
- Basic reports
- ✓ Student Management
- ✓ Results Management
- ✓ Attendance Tracking
- ✓ Fee Management

### Standard - ₦300,000/year
- Up to 1,000 students
- 100 teachers
- 50 classes
- Advanced reports
- ✓ All Basic Features
- ✓ API Access
- ✓ Custom Branding
- ✓ Priority Support

### Premium - ₦500,000+/year
- Up to 10,000 students
- 500 teachers
- 200 classes
- Advanced analytics
- Mobile app access
- ✓ All Standard Features
- ✓ Custom Integration
- ✓ Dedicated Account Manager
- ✓ White Label Options

---

## 🛠️ Common Tasks

### Create a New Academic Session
```
/admin/dashboard → Academic Sessions → Add New
```

### Add a Class
```
/admin/dashboard → Classes → Add New
```

### Register a Student
```
/admin/dashboard → Students → Add New
```

### Record Attendance
```
/admin/dashboard → Attendance → Record
```

### Add Fees
```
/admin/dashboard → Fees → Add New
```

### Enter Results
```
/admin/dashboard → Results → Upload
```

---

## 🌐 Multi-Tenancy Setup

Scolarstica supports multi-tenancy via subdomains:

### Local Development (Windows XAMPP)

Edit `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1       localhost
127.0.0.1       demo.localhost
127.0.0.1       school1.localhost
127.0.0.1       school2.localhost
```

Then access:
- `http://demo.localhost:8000` - Demo school
- `http://school1.localhost:8000` - Custom school
- `http://localhost:8000` - Landing page

### Production Setup

Configure your DNS to point subdomains to your server:

```
*.yourdomain.com    A    your.server.ip
yourdomain.com      A    your.server.ip
```

---

## 📧 Email Configuration

Configure email in `.env`:

```
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@scolarstica.com
```

---

## 💳 Payment Integration

### Currently Supported (Demo Mode)
- Paystack (simulated)

### To Enable Real Payments
1. Get API keys from Paystack
2. Update `.env`:
   ```
   PAYSTACK_PUBLIC_KEY=your_public_key
   PAYSTACK_SECRET_KEY=your_secret_key
   ```
3. Update `SchoolSetupController@processPayment`

---

## 🔒 Security Best Practices

1. **Change Default Password**
   - Admin dashboard → Settings → Change Password

2. **Update .env Variables**
   - `APP_KEY` - Already generated
   - `APP_ENV` - Set to 'production' in production
   - `APP_DEBUG` - Set to 'false' in production

3. **Use Strong Passwords**
   - Minimum 8 characters
   - Mix of letters, numbers, symbols

4. **Database Backups**
   - Set up regular automated backups
   - Use `php artisan backup:run` (if Laravel Backup package installed)

5. **SSL Certificate**
   - Install Let's Encrypt SSL
   - Enforce HTTPS in production

---

## 🐛 Troubleshooting

### "SQLSTATE[HY000] [2002] No such file or directory"
- Check database credentials in `.env`
- Ensure MySQL is running
- Create database: `mysql -u root -e "CREATE DATABASE scolarstica;"`

### "Call to undefined function config()"
- Run: `php artisan config:cache`
- Clear cache: `php artisan cache:clear`

### "No encryption key has been generated"
- Run: `php artisan key:generate`

### Assets not loading (CSS/JS)
- Run: `npm run build`
- Clear browser cache
- Check: `php artisan storage:link`

### Can't access /admin/dashboard
- Login first at `/school/login`
- Check user role: must be 'admin'
- Verify school subdomain is set up

### Blank page or 500 error
- Check Laravel logs: `storage/logs/laravel.log`
- Run: `php artisan config:clear`
- Run: `php artisan view:clear`

---

## 📚 Full Documentation

For detailed documentation, see:

- **API Documentation**: [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- **Setup Guide**: [SETUP_GUIDE.md](SETUP_GUIDE.md)
- **Deployment Guide**: [DEPLOYMENT.md](DEPLOYMENT.md)
- **README**: [README.md](README.md)

---

## 🆘 Support

For issues or questions:

1. Check the troubleshooting section above
2. Review Laravel logs: `storage/logs/laravel.log`
3. Check browser console for errors
4. Contact support@scolarstica.com

---

## 📝 License

Proprietary - All rights reserved

---

## 🎉 You're All Set!

Your Scolarstica installation is ready. Visit `http://localhost:8000` and start exploring!

**Next Steps:**
1. Visit the landing page
2. Select a pricing plan
3. Register a school
4. Login to the admin dashboard
5. Create academic sessions and classes
6. Add students and teachers
7. Start managing your school!

Happy managing! 🎓
