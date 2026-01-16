@extends('layouts.school-setup')

@section('title', 'Customize Your School')

@section('content')
<div class="setup-card">
    <h1 class="text-3xl font-bold mb-2 text-center">Customize Your School</h1>
    <p class="text-center text-gray-600 mb-8">Make it uniquely yours</p>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('school-setup.update-customize', $registration->id) }}" method="POST" class="space-y-4">
        @csrf

        <div class="form-group">
            <label>Website Template *</label>
            <select name="template_id" required>
                <option value="">Select a template</option>
                @foreach($templates as $template)
                <option value="{{ $template->id }}">{{ $template->name }}</option>
                @endforeach
            </select>
            @error('template_id') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Primary Color (Hex) *</label>
            <input type="color" name="primary_color" value="{{ old('primary_color', '#2563eb') }}">
            @error('primary_color') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Secondary Color (Hex) *</label>
            <input type="color" name="secondary_color" value="{{ old('secondary_color', '#1e40af') }}">
            @error('secondary_color') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>About Your School</label>
            <textarea name="about" rows="4" placeholder="Tell us about your school...">{{ old('about', $school->about) }}</textarea>
        </div>

        <div class="form-group">
            <label>Student Registration Type *</label>
            <select name="registration_type" required>
                <option value="closed">Closed - Registration by admin only</option>
                <option value="open">Open - Students can self-register</option>
                <option value="by_invite">By Invite - Students need an invitation code</option>
            </select>
            @error('registration_type') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="flex items-center">
                <input type="checkbox" name="website_enabled" value="1" checked>
                <span class="ml-2">Enable public website</span>
            </label>
        </div>

        <div class="btn-group">
            <a href="{{ route('school-setup.payment', $registration->id) }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Continue</button>
        </div>
    </form>
</div>
@endsection
