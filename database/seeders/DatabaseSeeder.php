<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use App\Models\AcademicSession;
use App\Models\Term;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\SubscriptionPlan;
use App\Models\SchoolTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // First, create subscription plans
        $this->createSubscriptionPlans();

        // Create templates
        $this->createTemplates();

        // Create a school
        $school = School::create([
            'name' => 'Demo School',
            'slug' => 'demo-school',
            'subdomain' => 'demo',
            'email' => 'admin@demoschool.com',
            'phone' => '0700000000',
            'address' => '123 School Street',
            'motto' => 'Excellence in Education',
            'is_active' => true,
        ]);

        // Create admin user
        User::create([
            'school_id' => $school->id,
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@demoschool.com',
            'phone' => '0700000001',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create academic session
        $session = AcademicSession::create([
            'school_id' => $school->id,
            'name' => '2024/2025',
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
            'is_current' => true,
        ]);

        // Create terms
        Term::create([
            'academic_session_id' => $session->id,
            'name' => 'Term 1',
            'start_date' => now()->startOfYear(),
            'end_date' => now()->addMonths(4),
            'is_current' => true,
        ]);

        Term::create([
            'academic_session_id' => $session->id,
            'name' => 'Term 2',
            'start_date' => now()->addMonths(4),
            'end_date' => now()->addMonths(8),
            'is_current' => false,
        ]);

        Term::create([
            'academic_session_id' => $session->id,
            'name' => 'Term 3',
            'start_date' => now()->addMonths(8),
            'end_date' => now()->endOfYear(),
            'is_current' => false,
        ]);

        // Create classes
        foreach (['Form One', 'Form Two', 'Form Three', 'Form Four'] as $className) {
            Classes::create([
                'school_id' => $school->id,
                'name' => $className,
                'section' => 'A',
                'capacity' => 50,
            ]);
        }

        // Create subjects
        $subjects = ['English', 'Mathematics', 'Science', 'History', 'Geography', 'Kiswahili', 'Religious Studies'];
        foreach ($subjects as $name) {
            Subject::create([
                'school_id' => $school->id,
                'name' => $name,
                'code' => strtoupper(substr($name, 0, 3)),
            ]);
        }
    }

    private function createSubscriptionPlans()
    {
        SubscriptionPlan::firstOrCreate(['slug' => 'basic'], [
            'name' => 'Basic',
            'slug' => 'basic',
            'price_naira' => 150000,
            'duration_days' => 365,
            'description' => 'Perfect for small schools',
            'max_students' => 200,
            'max_teachers' => 20,
            'max_classes' => 10,
            'has_api' => false,
            'has_reports' => true,
            'has_mobile_app' => false,
            'features' => json_encode([
                'Student Management',
                'Results Management',
                'Attendance Tracking',
                'Fee Management',
                'Announcements',
                'Basic Reports'
            ]),
            'is_active' => true,
        ]);

        SubscriptionPlan::firstOrCreate(['slug' => 'standard'], [
            'name' => 'Standard',
            'slug' => 'standard',
            'price_naira' => 300000,
            'duration_days' => 365,
            'description' => 'Great for growing schools',
            'max_students' => 1000,
            'max_teachers' => 100,
            'max_classes' => 50,
            'has_api' => true,
            'has_reports' => true,
            'has_mobile_app' => false,
            'features' => json_encode([
                'All Basic Features',
                'Advanced Reports',
                'Custom Branding',
                'API Access',
                'Priority Support',
                'Data Backup'
            ]),
            'is_active' => true,
        ]);

        SubscriptionPlan::firstOrCreate(['slug' => 'premium'], [
            'name' => 'Premium',
            'slug' => 'premium',
            'price_naira' => 500000,
            'duration_days' => 365,
            'description' => 'Enterprise-grade solution',
            'max_students' => 10000,
            'max_teachers' => 500,
            'max_classes' => 200,
            'has_api' => true,
            'has_reports' => true,
            'has_mobile_app' => true,
            'features' => json_encode([
                'All Standard Features',
                'Mobile App',
                'Advanced Analytics',
                'Custom Integration',
                'Dedicated Account Manager',
                'White Label Options',
                'SLA Guarantee'
            ]),
            'is_active' => true,
        ]);
    }

    private function createTemplates()
    {
        SchoolTemplate::firstOrCreate(['slug' => 'modern'], [
            'name' => 'Modern Blue',
            'slug' => 'modern',
            'description' => 'Contemporary design with blue theme',
            'sections' => json_encode([
                'header' => ['logo', 'navigation', 'cta'],
                'hero' => ['title', 'subtitle', 'image'],
                'about' => ['text', 'image'],
                'admissions' => ['form', 'requirements'],
                'contact' => ['form', 'map', 'info']
            ]),
            'colors' => json_encode([
                'primary' => '#2563eb',
                'secondary' => '#1e40af',
                'accent' => '#0ea5e9'
            ]),
            'fonts' => json_encode([
                'heading' => 'Inter',
                'body' => 'Inter'
            ]),
            'is_active' => true,
        ]);

        SchoolTemplate::firstOrCreate(['slug' => 'classic'], [
            'name' => 'Classic Green',
            'slug' => 'classic',
            'description' => 'Traditional design with green theme',
            'sections' => json_encode([
                'header' => ['logo', 'navigation'],
                'hero' => ['title', 'image'],
                'about' => ['text', 'features'],
                'admissions' => ['info', 'contact'],
                'contact' => ['form', 'details']
            ]),
            'colors' => json_encode([
                'primary' => '#059669',
                'secondary' => '#047857',
                'accent' => '#10b981'
            ]),
            'fonts' => json_encode([
                'heading' => 'Inter',
                'body' => 'Inter'
            ]),
            'is_active' => true,
        ]);

        SchoolTemplate::firstOrCreate(['slug' => 'professional'], [
            'name' => 'Professional Purple',
            'slug' => 'professional',
            'description' => 'Professional design with purple theme',
            'sections' => json_encode([
                'header' => ['logo', 'navigation', 'search'],
                'hero' => ['title', 'subtitle', 'image', 'cta'],
                'features' => ['grid'],
                'testimonials' => ['carousel'],
                'footer' => ['links', 'contact']
            ]),
            'colors' => json_encode([
                'primary' => '#7c3aed',
                'secondary' => '#6d28d9',
                'accent' => '#a78bfa'
            ]),
            'fonts' => json_encode([
                'heading' => 'Inter',
                'body' => 'Inter'
            ]),
            'is_active' => true,
        ]);
    }
}

