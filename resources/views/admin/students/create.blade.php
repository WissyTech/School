@extends('layouts.app')

@section('title', 'Add Student')
@section('page-title', 'Add New Student')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.students.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                    <input type="text" name="first_name" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('first_name') }}">
                    @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                    <input type="text" name="last_name" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('last_name') }}">
                    @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('email') }}">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                    <input type="text" name="phone" class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('phone') }}">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Admission Number *</label>
                    <input type="text" name="admission_number" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('admission_number') }}">
                    @error('admission_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class *</label>
                    <select name="class_id" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }} {{ $class->section }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth *</label>
                    <input type="date" name="date_of_birth" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('date_of_birth') }}">
                    @error('date_of_birth') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                    <select name="gender" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Admission Date *</label>
                <input type="date" name="admission_date" required class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('admission_date', date('Y-m-d')) }}">
                @error('admission_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                <textarea name="address" rows="3" class="w-full px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500">{{ old('address') }}</textarea>
            </div>
            
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.students.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Add Student</button>
            </div>
        </form>
    </div>
</div>
@endsection