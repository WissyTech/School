<?php

namespace App\Http\Controllers;

use App\Models\SchoolRegistration;
use App\Models\SubscriptionPlan;
use App\Models\SchoolTemplate;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SchoolSetupController extends Controller
{
    public function showPlans()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price_naira')
            ->get();
        
        return view('school-setup.select-plan', compact('plans'));
    }

    public function showRegistration($planSlug)
    {
        $plan = SubscriptionPlan::where('slug', $planSlug)
            ->where('is_active', true)
            ->firstOrFail();
        
        return view('school-setup.registration', compact('plan'));
    }

    public function storeRegistration(Request $request, $planSlug)
    {
        $plan = SubscriptionPlan::where('slug', $planSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'school_name' => 'required|string|max:255|unique:schools,name',
            'email' => 'required|email|unique:school_registrations|unique:users,email',
            'phone' => 'required|string',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:school_registrations,admin_email|unique:users,email',
            'admin_password' => 'required|min:8|confirmed',
        ]);

        $registration = SchoolRegistration::create([
            'school_name' => $validated['school_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'admin_name' => $validated['admin_name'],
            'admin_email' => $validated['admin_email'],
            'admin_password_hash' => Hash::make($validated['admin_password']),
            'subscription_plan' => $plan->slug,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        return redirect()->route('school-setup.payment', $registration->id)
            ->with('success', 'Registration complete. Proceed to payment.');
    }

    public function showPayment($registrationId)
    {
        $registration = SchoolRegistration::findOrFail($registrationId);
        $plan = SubscriptionPlan::where('slug', $registration->subscription_plan)->firstOrFail();
        
        return view('school-setup.payment', compact('registration', 'plan'));
    }

    public function processPayment(Request $request, $registrationId)
    {
        $registration = SchoolRegistration::findOrFail($registrationId);
        $plan = SubscriptionPlan::where('slug', $registration->subscription_plan)->firstOrFail();

        $validated = $request->validate([
            'payment_method' => 'required|in:card,bank_transfer,ussd',
            'amount_paid' => 'required|numeric|min:' . $plan->price_naira,
        ]);

        // Simulate payment processing
        $registration->update([
            'payment_status' => 'completed',
            'payment_reference' => 'PAY-' . date('YmdHis'),
            'amount_paid' => $validated['amount_paid'],
            'status' => 'completed',
            'expires_at' => now()->addDays($plan->duration_days),
        ]);

        // Create the school and admin user
        $this->createSchool($registration, $plan);

        return redirect()->route('school-setup.customize', $registration->id)
            ->with('success', 'Payment successful! Now customize your school.');
    }

    public function showCustomize($registrationId)
    {
        $registration = SchoolRegistration::findOrFail($registrationId);
        $templates = SchoolTemplate::where('is_active', true)->get();
        
        $school = School::where('email', $registration->email)->firstOrFail();
        
        return view('school-setup.customize', compact('registration', 'school', 'templates'));
    }

    public function updateCustomization(Request $request, $registrationId)
    {
        $registration = SchoolRegistration::findOrFail($registrationId);
        $school = School::where('email', $registration->email)->firstOrFail();

        $validated = $request->validate([
            'template_id' => 'required|exists:school_templates,id',
            'primary_color' => 'nullable|regex:/^#(?:[0-9a-f]{3}){1,2}$/i',
            'secondary_color' => 'nullable|regex:/^#(?:[0-9a-f]{3}){1,2}$/i',
            'about' => 'nullable|string',
            'website_enabled' => 'boolean',
            'registration_type' => 'required|in:open,closed,by_invite',
        ]);

        $school->update([
            'template_id' => $validated['template_id'],
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'about' => $validated['about'],
            'website_enabled' => $validated['website_enabled'] ?? true,
            'registration_type' => $validated['registration_type'],
        ]);

        return redirect()->route('school-setup.complete', $registrationId)
            ->with('success', 'Customization saved!');
    }

    public function showComplete($registrationId)
    {
        $registration = SchoolRegistration::findOrFail($registrationId);
        $school = School::where('email', $registration->email)->firstOrFail();
        $admin = User::where('email', $registration->admin_email)->firstOrFail();
        
        return view('school-setup.complete', compact('registration', 'school', 'admin'));
    }

    private function createSchool($registration, $plan)
    {
        $school = School::create([
            'name' => $registration->school_name,
            'slug' => Str::slug($registration->school_name),
            'subdomain' => Str::slug($registration->school_name),
            'email' => $registration->email,
            'phone' => $registration->phone,
            'subscription_plan' => $plan->slug,
            'subscription_expires_at' => now()->addDays($plan->duration_days),
            'is_active' => true,
        ]);

        // Create admin user
        $adminUser = User::create([
            'school_id' => $school->id,
            'first_name' => explode(' ', $registration->admin_name)[0],
            'last_name' => implode(' ', array_slice(explode(' ', $registration->admin_name), 1)),
            'email' => $registration->admin_email,
            'password' => $registration->admin_password_hash,
            'role' => 'admin',
            'is_active' => true,
        ]);

        return $school;
    }
}
