@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Welcome, {{ auth()->user()->first_name }}!</h1>
        <p class="text-gray-600">{{ $currentSession->name ?? 'No active session' }} - {{ $currentTerm->name ?? '' }}</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Class</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ auth()->user()->student->class->name }}</p>
                </div>
                <i class="fas fa-school text-indigo-600 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Admission No</p>
                    <p class="text-2xl font-bold text-green-600">{{ auth()->user()->student->admission_number }}</p>
                </div>
                <i class="fas fa-id-card text-green-600 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Attendance</p>
                    <p class="text-2xl font-bold text-purple-600">95%</p>
                </div>
                <i class="fas fa-calendar-check text-purple-600 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Quick Actions</h3>
            </div>
            <div class="space-y-3">
                <a href="{{ route('student.results') }}" class="block p-4 border rounded hover:bg-gray-50 transition">
                    <i class="fas fa-chart-line text-indigo-600 mr-2"></i> View Results
                </a>
                <a href="{{ route('student.attendance') }}" class="block p-4 border rounded hover:bg-gray-50 transition">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i> View Attendance
                </a>
                <a href="{{ route('student.fees') }}" class="block p-4 border rounded hover:bg-gray-50 transition">
                    <i class="fas fa-money-bill text-purple-600 mr-2"></i> View Fees
                </a>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4">Recent Announcements</h3>
            @forelse($announcements as $announcement)
                <div class="border-b py-3 last:border-b-0">
                    <h4 class="font-semibold">{{ $announcement->title }}</h4>
                    <p class="text-sm text-gray-600">{{ Str::limit($announcement->content, 100) }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $announcement->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No announcements</p>
            @endforelse
        </div>
    </div>
</div>
@endsection