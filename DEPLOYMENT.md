# Deployment & Testing Guide

## Pre-Deployment Checklist

- [ ] Database migrations completed
- [ ] Environment variables configured
- [ ] Assets built (npm run build)
- [ ] Tests passing
- [ ] Security headers configured
- [ ] SSL certificate installed
- [ ] Backup strategy in place

## Local Development

### Quick Start

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Create database
mysql -u root -e "CREATE DATABASE scolarstica;"

# 4. Run migrations and seeding
php artisan migrate
php artisan db:seed

# 5. Build assets
npm run build

# 6. Start development server
php artisan serve
# Or use Laravel Sail if Docker is installed
./vendor/bin/sail up

# 7. Access at http://localhost:8000
```

## Testing

### Unit Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Unit/StudentTest.php

# Run tests with coverage
php artisan test --coverage

# Run tests in specific namespace
php artisan test --filter Student
```

### Test Examples

Create tests in `tests/Feature/` or `tests/Unit/`:

```php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\School;

class StudentControllerTest extends TestCase
{
    public function test_admin_can_list_students()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)
            ->get('/admin/students');
            
        $response->assertStatus(200);
        $response->assertViewHas('students');
    }

    public function test_create_student()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)
            ->post('/admin/students', [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john@example.com',
                'class_id' => 1,
                'admission_number' => 'ADM001',
                'admission_date' => '2024-01-15',
                'date_of_birth' => '2008-05-20',
                'gender' => 'male',
            ]);
            
        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseHas('students', ['admission_number' => 'ADM001']);
    }
}
```

## Production Deployment

### Environment Setup

1. **Update .env for production**

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your.mysql.server
DB_DATABASE=scolarstica_prod
DB_USERNAME=prod_user
DB_PASSWORD=strong_password

CACHE_DRIVER=redis
SESSION_DRIVER=cookie
QUEUE_CONNECTION=redis
```

2. **Install on Server**

```bash
# Install PHP and required extensions
sudo apt-get install php php-mysql php-mbstring php-xml php-bcmath php-curl

# Install Node.js and npm
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install nodejs

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Clone repository
git clone https://github.com/yourepo/scolarstica.git
cd scolarstica
```

3. **Setup Database**

```bash
# Create MySQL database and user
mysql -u root -p
CREATE DATABASE scolarstica_prod;
CREATE USER 'school_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON scolarstica_prod.* TO 'school_user'@'localhost';
FLUSH PRIVILEGES;
```

4. **Deploy Application**

```bash
# Install composer dependencies
composer install --no-dev --optimize-autoloader

# Build npm assets
npm install
npm run build

# Setup Laravel
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
sudo chown -R www-data:www-data /path/to/scolarstica
sudo chmod -R 755 /path/to/scolarstica
sudo chmod -R 775 storage/ bootstrap/cache/
```

5. **Configure Web Server (Nginx)**

```nginx
server {
    listen 443 ssl http2;
    server_name yourdomain.com;

    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;

    root /var/www/scolarstica/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Cache static assets
    location ~* \.(css|js|gif|jpe?g|png|woff2?|eot|ttf|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

6. **Setup SSL (Let's Encrypt)**

```bash
sudo apt-get install certbot python3-certbot-nginx
sudo certbot certonly --nginx -d yourdomain.com
```

### Monitoring

```bash
# Monitor logs
tail -f storage/logs/laravel.log

# Monitor database
mysql -u school_user -p
SELECT * FROM users;

# Monitor disk space
df -h

# Monitor memory usage
free -h
```

## Backup Strategy

### Automated Daily Backup

```bash
# Create backup script: backup.sh
#!/bin/bash
BACKUP_DIR="/backups/scolarstica"
DB_NAME="scolarstica_prod"
DB_USER="school_user"
DATE=$(date +%Y%m%d_%H%M%S)

# Backup database
mysqldump -u $DB_USER -p $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/scolarstica/

# Remove old backups (keep last 30 days)
find $BACKUP_DIR -mtime +30 -delete

# Upload to cloud storage (optional)
# aws s3 cp $BACKUP_DIR s3://your-bucket/backups/
```

Add to crontab:
```
0 2 * * * /path/to/backup.sh
```

## Scaling Considerations

### Caching

```php
// Use Redis for caching
config(['cache.default' => 'redis']);

// Cache expensive queries
$students = Cache::remember('students_' . $schoolId, now()->addHours(1), function () {
    return Student::all();
});
```

### Database Optimization

```sql
-- Add indexes for frequently searched columns
ALTER TABLE students ADD INDEX idx_admission_number (admission_number);
ALTER TABLE students ADD INDEX idx_class_id (class_id);
ALTER TABLE results ADD INDEX idx_student_term (student_id, term_id);
```

### Queue Processing

For large operations, use queues:

```php
// Dispatch job
ProcessResultsUpload::dispatch($resultsData);

// Run queue worker
php artisan queue:work
```

## Troubleshooting

### Database Connection Issues

```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

### Permission Issues

```bash
# Fix permissions
sudo chown -R www-data:www-data /var/www/scolarstica
sudo chmod -R 755 /var/www/scolarstica
sudo chmod -R 775 /var/www/scolarstica/storage
sudo chmod -R 775 /var/www/scolarstica/bootstrap/cache
```

### Out of Memory

```bash
# Increase PHP memory
php -d memory_limit=-1 artisan command:name
```

### Clear Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
```

## Performance Optimization

1. **Enable Query Caching**
```php
// In AppServiceProvider
if (! app()->isLocal()) {
    URL::forceScheme('https');
    URL::forceRootUrl(config('app.url'));
}
```

2. **Setup CDN**
```blade
<link rel="stylesheet" href="{{ cdn('css/app.css') }}">
<script src="{{ cdn('js/app.js') }}"></script>
```

3. **Database Connection Pooling**
Configure in .env:
```
DB_CONNECTION=mysql
DB_POOL_SIZE=5
```

4. **HTTP/2 Server Push**
Configure in Nginx for critical assets
