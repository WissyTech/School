@extends('layouts.admin')

@section('title', 'Add Teacher')
@section('page-title', 'Add New Teacher')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.teachers.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-medium mb-2">First Name *</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full border rounded px-3 py-2" required>
                @error('first_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Last Name *</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border rounded px-3 py-2" required>
                @error('last_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" required>
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Employee ID *</label>
                <input type="text" name="employee_id" value="{{ old('employee_id') }}" class="w-full border rounded px-3 py-2" required>
                @error('employee_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Employment Date *</label>
                <input type="date" name="employment_date" value="{{ old('employment_date') }}" class="w-full border rounded px-3 py-2" required>
                @error('employment_date') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Qualification</label>
                <input type="text" name="qualification" value="{{ old('qualification') }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium mb-2">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium mb-2">Gender</label>
                <select name="gender" class="w-full border rounded px-3 py-2">
                    <option>Select</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label class="block font-medium mb-2">Address</label>
            <textarea name="address" class="w-full border rounded px-3 py-2" rows="3">{{ old('address') }}</textarea>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save</button>
            <a href="{{ route('admin.teachers.index') }}" class="border px-6 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>
@endsection
