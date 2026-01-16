@extends('layouts.school-setup')

@section('title', 'Register Your School')

@section('content')
<div class="setup-card">
    <h1 class="text-3xl font-bold mb-2 text-center">Create Your School Account</h1>
    <p class="text-center text-gray-600 mb-8">Setting up with the <strong>{{ $plan->name }}</strong> plan</p>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('school-setup.store-registration', $plan->slug) }}" method="POST" class="space-y-4">
        @csrf

        <h3 class="text-lg font-bold mt-6 mb-4">School Information</h3>

        <div class="form-group">
            <label>School Name *</label>
            <input type="text" name="school_name" value="{{ old('school_name') }}" required>
            @error('school_name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>School Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>School Phone *</label>
            <input type="tel" name="phone" value="{{ old('phone') }}" required>
            @error('phone') <span class="error">{{ $message }}</span> @enderror
        </div>

        <h3 class="text-lg font-bold mt-6 mb-4">Admin Information</h3>

        <div class="form-group">
            <label>Admin Full Name *</label>
            <input type="text" name="admin_name" value="{{ old('admin_name') }}" required>
            @error('admin_name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Admin Email *</label>
            <input type="email" name="admin_email" value="{{ old('admin_email') }}" required>
            @error('admin_email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="admin_password" required>
            @error('admin_password') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="admin_password_confirmation" required>
        </div>

        <div class="btn-group mt-6">
            <a href="{{ route('school-setup.plans') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Continue to Payment</button>
        </div>
    </form>
</div>
@endsection
