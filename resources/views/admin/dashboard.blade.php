<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Students</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_students'] }}</p>
            </div>
            <div class="bg-indigo-100 p-3 rounded-full">
                <i class="fas fa-user-graduate text-indigo-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Teachers</p>
                <p class="text-3xl font-bold text-green-600">{{ $stats['total_teachers'] }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-chalkboard-teacher text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Classes</p>
                <p class="text-3xl font-bold text-purple-600">{{ $stats['total_classes'] }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-school text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Announcements</p>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['recent_announcements']->count() }}</p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="fas fa-bullhorn text-orange-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Recent Announcements</h3>
        @forelse($stats['recent_announcements'] as $announcement)
            <div class="border-b py-3 last:border-b-0">
                <h4 class="font-semibold">{{ $announcement->title }}</h4>
                <p class="text-sm text-gray-600">{{ Str::limit($announcement->content, 100) }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $announcement->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">No announcements yet</p>
        @endforelse
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.students.create') }}" class="block p-4 border rounded hover:bg-gray-50">
                <i class="fas fa-user-plus text-indigo-600 mr-2"></i> Add New Student
            </a>
            <a href="{{ route('admin.teachers.index') }}" class="block p-4 border rounded hover:bg-gray-50">
                <i class="fas fa-user-plus text-green-600 mr-2"></i> Add New Teacher
            </a>
            <a href="{{ route('admin.results.upload') }}" class="block p-4 border rounded hover:bg-gray-50">
                <i class="fas fa-upload text-purple-600 mr-2"></i> Upload Results
            </a>
            <a href="{{ route('admin.announcements.create') }}" class="block p-4 border rounded hover:bg-gray-50">
                <i class="fas fa-bullhorn text-orange-600 mr-2"></i> Create Announcement
            </a>
        </div>
    </div>
</div>
@endsection