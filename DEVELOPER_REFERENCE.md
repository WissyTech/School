# Scolarstica - Developer Reference Guide

Quick reference guide for developers working with Scolarstica.

---

## 🛠️ Common Commands

### Application Setup
```bash
# Fresh install
php artisan scolarstica:setup

# Generate key
php artisan key:generate

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Database
```bash
# Run migrations
php artisan migrate

# Rollback last batch
php artisan migrate:rollback

# Fresh migrations + seeding
php artisan migrate:fresh --seed

# Seed data
php artisan db:seed

# Create migration
php artisan make:migration create_table_name
```

### Development
```bash
# Start dev server
php artisan serve

# Watch assets (requires npm run dev terminal)
npm run dev

# Build for production
npm run build

# Run tests
php artisan test
```

### Code Generation
```bash
# Create controller
php artisan make:controller ControllerName

# Create model with migration
php artisan make:model ModelName -m

# Create middleware
php artisan make:middleware MiddlewareName

# Create seeder
php artisan make:seeder SeederName
```

---

## 📁 File Structure Reference

### Controllers Location
```
app/Http/Controllers/
├── LandingController.php       # Public pages
├── SchoolSetupController.php   # Onboarding
├── DashboardController.php     # Admin stats
└── [ResourceController].php    # CRUD operations
```

### Models Location
```
app/Models/
├── User.php                    # User with roles
├── School.php                  # Multi-tenant core
├── Student.php                 # Student records
├── AcademicSession.php         # Sessions
├── Term.php                    # Terms
├── Classes.php                 # Classes
├── Subject.php                 # Subjects
├── Result.php                  # Results
├── Attendance.php              # Attendance
├── Fee.php                     # Fees
├── FeePayment.php              # Payments
├── Announcement.php            # Announcements
├── SubscriptionPlan.php        # Plans
├── SchoolTemplate.php          # Templates
└── SchoolRegistration.php      # Registrations
```

### Views Location
```
resources/views/
├── layouts/
│   ├── landing.blade.php       # Public layout
│   └── school-setup.blade.php  # Setup layout
├── landing/
│   ├── index.blade.php
│   ├── pricing.blade.php
│   ├── features.blade.php
│   ├── about.blade.php
│   └── contact.blade.php
└── school-setup/
    ├── select-plan.blade.php
    ├── registration.blade.php
    ├── payment.blade.php
    ├── customize.blade.php
    └── complete.blade.php
```

### Routes Location
```
routes/web.php - All routes defined here
Organized into groups:
├── Public landing routes (no middleware)
├── Setup routes (no middleware)
├── School website routes (school middleware)
├── Authentication routes
├── Admin routes (role middleware)
├── Student routes (role middleware)
└── Parent routes (role middleware)
```

### Migrations Location
```
database/migrations/
├── 0001_* - Default Laravel tables
└── 2024_* - Application tables
```

---

## 🏗️ Architecture Patterns

### Controller Pattern
```php
// Standard CRUD controller
class ResourceController extends Controller
{
    // List all
    public function index()
    {
        $items = Model::where('school_id', auth()->user()->school_id)->get();
        return view('resources.index', compact('items'));
    }

    // Show create form
    public function create()
    {
        return view('resources.create');
    }

    // Store in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field' => 'required|string|max:255',
        ]);

        auth()->user()->school->resources()->create($validated);
        return redirect()->route('resources.index')->with('success', 'Created!');
    }

    // Show specific item
    public function show(Model $model)
    {
        return view('resources.show', compact('model'));
    }

    // Show edit form
    public function edit(Model $model)
    {
        return view('resources.edit', compact('model'));
    }

    // Update in database
    public function update(Request $request, Model $model)
    {
        $validated = $request->validate([...]);
        $model->update($validated);
        return redirect()->route('resources.show', $model);
    }

    // Delete from database
    public function destroy(Model $model)
    {
        $model->delete();
        return redirect()->route('resources.index');
    }
}
```

### Model Pattern
```php
// Standard model with relationships
class Model extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['field1', 'field2'];

    // Relationships
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function relatedItems()
    {
        return $this->hasMany(RelatedModel::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }
}
```

### Middleware Pattern
```php
// Standard middleware
class CustomMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check condition
        if (condition) {
            return abort(403);
        }

        return $next($request);
    }
}
```

---

## 🔐 Security Practices

### Always Include School ID
```php
// ❌ Wrong - Not filtered by school
$students = Student::all();

// ✅ Correct - Filtered by school
$students = Student::where('school_id', auth()->user()->school_id)->get();
```

### Use Middleware for Routes
```php
// ❌ Wrong - No protection
Route::post('/admin/students', [StudentController::class, 'store']);

// ✅ Correct - With middleware
Route::post('/admin/students', [StudentController::class, 'store'])
    ->middleware(['auth', 'role:admin']);
```

### Validate User Input
```php
// Always validate
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'school_id' => 'required|exists:schools,id',
]);
```

### Use Authorization Policies
```php
// Check before action
if (!auth()->user()->can('create', Student::class)) {
    abort(403);
}
```

---

## 📊 Database Relationships

### Key Relationships
```
School (1) ──→ (Many) Users
         ──→ (Many) Students
         ──→ (Many) Teachers
         ──→ (Many) Classes
         ──→ (Many) Subjects
         ──→ (Many) Results
         ──→ (Many) Attendance
         ──→ (Many) Fees

Class (1) ──→ (Many) Students
       ──→ (Many) Results
       ──→ (Many) Attendance

Student (1) ──→ (Many) Results
        ──→ (Many) Attendance
        ──→ (Many) Fees
        ──→ (Many) Parents (M2M)

Teacher (1) ──→ (Many) Classes
        ──→ (Many) Results

Parent (1) ──→ (Many) Students (M2M)
```

---

## 🎨 Tailwind CSS Classes

### Common Classes Used
```html
<!-- Layout -->
<div class="flex items-center justify-center">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">

<!-- Spacing -->
<div class="p-4 m-2 mb-4">

<!-- Colors -->
<div class="bg-blue-500 text-white">

<!-- Text -->
<h1 class="text-4xl font-bold">

<!-- Buttons -->
<button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">

<!-- Forms -->
<input class="w-full px-3 py-2 border rounded">
<select class="w-full px-3 py-2 border rounded">

<!-- Cards -->
<div class="bg-white rounded-lg shadow-md p-4">

<!-- Animations -->
<div class="animate-fade-in">
<div class="transition duration-300 hover:scale-105">
```

---

## 🧪 Testing Structure

### PHPUnit Tests
```php
// tests/Feature/YourTest.php
class YourTest extends TestCase
{
    public function test_example()
    {
        $response = $this->get('/endpoint');
        $response->assertStatus(200);
    }

    public function test_authenticated_user()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertOk();
    }
}
```

Run tests:
```bash
php artisan test
```

---

## 📝 Code Style Guide

### Naming Conventions

**Controllers**: ResourceController
```php
class StudentController extends Controller { }
class ResultController extends Controller { }
```

**Models**: Singular
```php
class Student extends Model { }
class Result extends Model { }
```

**Tables**: Plural
```php
Schema::create('students', function ...)
Schema::create('results', function ...)
```

**Variables**: camelCase
```php
$totalStudents = ...
$activeClasses = ...
```

**Constants**: UPPER_SNAKE_CASE
```php
const MAX_STUDENTS = 1000;
const PAYMENT_PENDING = 'pending';
```

**Methods**: camelCase, descriptive
```php
public function calculateGradePoint($marks) { }
public function getActiveStudents() { }
```

---

## 🚀 Deployment Checklist

Before going to production:

### Code
- [ ] All tests passing
- [ ] No debug code
- [ ] Error handling implemented
- [ ] Security checks done

### Configuration
- [ ] .env configured for production
- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] MAIL configured

### Database
- [ ] Migrations run
- [ ] Data seeded
- [ ] Backups configured
- [ ] Indexes created

### Files
- [ ] Assets built (npm run build)
- [ ] Storage permissions set
- [ ] Logs writable
- [ ] Cache writable

### Security
- [ ] SSL certificate installed
- [ ] HTTPS enforced
- [ ] CORS configured
- [ ] Rate limiting enabled

### Monitoring
- [ ] Error tracking setup
- [ ] Performance monitoring
- [ ] Backup schedule
- [ ] Log rotation

---

## 🐛 Debugging Tips

### Enable Debug Mode (Development Only)
```
APP_DEBUG=true
```

### View SQL Queries
```php
DB::enableQueryLog();
// ... your code ...
dd(DB::getQueryLog());
```

### Dump Variables
```php
dd($variable);  // Die and dump
dump($variable); // Just dump
```

### Check User Data
```php
dd(auth()->user());
dd(auth()->user()->school);
```

### Log Messages
```php
Log::info('Message', ['data' => $data]);
Log::error('Error occurred', ['exception' => $e]);
// Check in: storage/logs/laravel.log
```

---

## 📚 Useful Resources

### Laravel Documentation
- Framework: https://laravel.com/docs
- Eloquent: https://laravel.com/docs/eloquent
- Blade: https://laravel.com/docs/blade
- Migrations: https://laravel.com/docs/migrations

### Tailwind CSS
- Documentation: https://tailwindcss.com/docs
- Components: https://tailwindcss.com/components

### PHP
- Official: https://www.php.net/docs.php
- PSR-12: https://www.php-fig.org/psr/psr-12/

---

## 🎯 Common Tasks

### Add a New Feature
1. Create migration: `php artisan make:migration create_feature_table`
2. Create model: `php artisan make:model FeatureName`
3. Create controller: `php artisan make:controller FeatureController`
4. Create views: `resources/views/feature/`
5. Add routes: `routes/web.php`
6. Run migration: `php artisan migrate`

### Modify a Model
1. Create migration: `php artisan make:migration add_field_to_model`
2. Update migration file
3. Run migration: `php artisan migrate`
4. Update Model (add to $fillable)

### Add Authentication
1. Check middleware: `app/Http/Middleware/Authenticate.php`
2. Add to routes: `->middleware('auth')`
3. User auto-loaded as auth()->user()

### Add Authorization
1. Create policy: `php artisan make:policy ModelPolicy`
2. Define methods in policy
3. Register in AuthServiceProvider
4. Use in controller: `$this->authorize('action', $model);`

---

## 💡 Best Practices

### Code Organization
- ✅ Keep methods small and focused
- ✅ Use meaningful variable names
- ✅ Add comments for complex logic
- ✅ DRY - Don't Repeat Yourself

### Performance
- ✅ Eager load relationships: `with()`
- ✅ Paginate large datasets: `paginate(15)`
- ✅ Index frequently queried columns
- ✅ Use select() to limit columns

### Security
- ✅ Always validate input
- ✅ Escape output
- ✅ Use prepared statements
- ✅ Implement RBAC

### Testing
- ✅ Test business logic
- ✅ Test edge cases
- ✅ Test error conditions
- ✅ Maintain test coverage

---

## 🎓 Learning Path

### Beginners
1. Read QUICKSTART.md
2. Set up local environment
3. Explore landing pages
4. Play with admin dashboard
5. Read model relationships

### Intermediate
1. Study controllers
2. Learn Eloquent ORM
3. Understand middleware
4. Explore migrations
5. Try modifying forms

### Advanced
1. Build new features
2. Optimize queries
3. Implement policies
4. Create APIs
5. Deploy to production

---

## 📞 Getting Help

### Documentation
- QUICKSTART.md - Setup
- FEATURES.md - Features
- API_DOCUMENTATION.md - APIs
- This file - Developer reference

### Community
- Laravel Forum: https://laracasts.com/discuss
- Stack Overflow: Tag with 'laravel'
- Laravel Discord: Community chat

### Support
- Email: support@scolarstica.com
- Check storage/logs/laravel.log for errors

---

**Last Updated**: 2024
**Version**: 1.0.0
**For**: Developers
