<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SchoolSetupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Parent\ParentDashboardController;

// Landing Page Routes (Public)
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('landing.pricing');
Route::get('/features', [LandingController::class, 'features'])->name('landing.features');
Route::get('/about-us', [LandingController::class, 'about'])->name('landing.about');
Route::get('/contact-us', [LandingController::class, 'contact'])->name('landing.contact');

// School Setup Routes
Route::get('/get-started', [SchoolSetupController::class, 'showPlans'])->name('school-setup.plans');
Route::get('/setup/{plan}/register', [SchoolSetupController::class, 'showRegistration'])->name('school-setup.register');
Route::post('/setup/{plan}/register', [SchoolSetupController::class, 'storeRegistration'])->name('school-setup.store-registration');
Route::get('/setup/{registration}/payment', [SchoolSetupController::class, 'showPayment'])->name('school-setup.payment');
Route::post('/setup/{registration}/payment', [SchoolSetupController::class, 'processPayment'])->name('school-setup.process-payment');
Route::get('/setup/{registration}/customize', [SchoolSetupController::class, 'showCustomize'])->name('school-setup.customize');
Route::post('/setup/{registration}/customize', [SchoolSetupController::class, 'updateCustomization'])->name('school-setup.update-customize');
Route::get('/setup/{registration}/complete', [SchoolSetupController::class, 'showComplete'])->name('school-setup.complete');

// Public school website
Route::middleware(['school'])->group(function () {
    Route::get('/school', [HomeController::class, 'index'])->name('home');
    Route::get('/school/about', [HomeController::class, 'about'])->name('about');
    Route::get('/school/admissions', [HomeController::class, 'admissions'])->name('admissions');
    Route::get('/school/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/school/announcements', [HomeController::class, 'announcements'])->name('announcements');
});

// Authentication
Route::get('/school/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['school', 'auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Classes
    Route::resource('classes', ClassController::class);
    
    // Subjects
    Route::resource('subjects', SubjectController::class)->except(['show', 'create', 'edit']);
    
    // Students
    Route::resource('students', StudentController::class);
    
    // Teachers
    Route::resource('teachers', TeacherController::class);
    
    // Academic Sessions & Terms
    Route::resource('sessions', AcademicSessionController::class);
    Route::post('sessions/{session}/set-current', [AcademicSessionController::class, 'setCurrent'])->name('sessions.set-current');
    Route::resource('sessions.terms', TermController::class)->shallow();
    Route::post('terms/{term}/set-current', [TermController::class, 'setCurrent'])->name('terms.set-current');
    
    // Results
    Route::get('results', [ResultController::class, 'index'])->name('results.index');
    Route::get('results/upload', [ResultController::class, 'upload'])->name('results.upload');
    Route::post('results/upload', [ResultController::class, 'store'])->name('results.store');
    Route::post('results/{result}/approve', [ResultController::class, 'approve'])->name('results.approve');
    Route::get('results/class/{class}', [ResultController::class, 'byClass'])->name('results.by-class');
    
    // Attendance
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    
    // Announcements
    Route::resource('announcements', AnnouncementController::class);
    Route::post('announcements/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('announcements.publish');
    
    // Fees
    Route::get('fees', [FeeController::class, 'index'])->name('fees.index');
    Route::post('fees/bulk-create', [FeeController::class, 'bulkCreate'])->name('fees.bulk-create');
    Route::post('fees/{fee}/payment', [FeeController::class, 'recordPayment'])->name('fees.payment');
    
    // School Settings
    Route::get('settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
});

// Student Routes
Route::middleware(['school', 'auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/results', [StudentDashboardController::class, 'results'])->name('results');
    Route::get('/results/{term}', [StudentDashboardController::class, 'termResults'])->name('results.term');
    Route::get('/attendance', [StudentDashboardController::class, 'attendance'])->name('attendance');
    Route::get('/fees', [StudentDashboardController::class, 'fees'])->name('fees');
});

// Parent Routes
Route::middleware(['school', 'auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/child/{student}/results', [ParentDashboardController::class, 'childResults'])->name('child.results');
    Route::get('/child/{student}/fees', [ParentDashboardController::class, 'childFees'])->name('child.fees');
    Route::get('/child/{student}/attendance', [ParentDashboardController::class, 'childAttendance'])->name('child.attendance');
});