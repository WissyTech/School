@extends('layouts.school-setup')

@section('title', 'Setup Complete')

@section('content')
<div class="setup-card">
    <div class="text-center">
        <div class="text-6xl mb-4">🎉</div>
        <h1 class="text-4xl font-bold mb-2">Welcome to Scolarstica!</h1>
        <p class="text-gray-600 mb-8">Your school is all set up and ready to go</p>
    </div>

    <div class="bg-green-50 border-l-4 border-green-600 p-6 mb-8">
        <h3 class="font-bold text-lg mb-4">Setup Summary</h3>
        <div class="space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-700">School Name:</span>
                <strong>{{ $school->name }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700">School Email:</span>
                <strong>{{ $school->email }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700">Plan:</span>
                <strong>{{ ucfirst($registration->subscription_plan) }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700">Admin Account:</span>
                <strong>{{ $admin->email }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-700">Valid Until:</span>
                <strong>{{ $registration->expires_at->format('M d, Y') }}</strong>
            </div>
        </div>
    </div>

    <div class="bg-blue-50 p-6 rounded mb-8">
        <h4 class="font-bold mb-3">📖 Next Steps:</h4>
        <ol class="list-decimal list-inside space-y-2 text-gray-700">
            <li>Log in to your admin dashboard</li>
            <li>Create an academic session and terms</li>
            <li>Add teachers and students</li>
            <li>Set up classes and subjects</li>
            <li>Invite parents and students to join</li>
        </ol>
    </div>

    <div class="form-group">
        <a href="{{ route('login') }}" class="btn btn-primary">Login to Your Dashboard</a>
    </div>

    <p class="text-center text-gray-600 text-sm mt-4">
        Need help? <a href="{{ route('landing.contact') }}" class="text-blue-600 hover:underline">Contact our support team</a>
    </p>
</div>
@endsection
