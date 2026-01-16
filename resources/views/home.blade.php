@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="py-12 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow-lg mb-12">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl font-bold mb-4">Welcome to School Management System</h1>
            <p class="text-xl mb-8">Comprehensive platform for managing school operations</p>
            @if(!auth()->check())
            <a href="{{ route('login') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100">Login Now</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-4xl font-bold text-blue-600 mb-3">📚</div>
            <h3 class="text-xl font-bold mb-2">Academic Management</h3>
            <p class="text-gray-600">Manage students, teachers, classes, and academic sessions</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-4xl font-bold text-green-600 mb-3">📊</div>
            <h3 class="text-xl font-bold mb-2">Results & Reports</h3>
            <p class="text-gray-600">Track student performance and generate detailed reports</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-4xl font-bold text-yellow-600 mb-3">💰</div>
            <h3 class="text-xl font-bold mb-2">Fee Management</h3>
            <p class="text-gray-600">Manage student fees and payment tracking</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Latest Announcements</h2>
        @forelse($announcements as $announcement)
        <div class="border-l-4 border-blue-500 pl-4 py-3 mb-4">
            <h3 class="font-bold text-lg">{{ $announcement->title }}</h3>
            <p class="text-gray-600 mb-2">{{ substr($announcement->content, 0, 150) }}...</p>
            <span class="text-sm text-gray-500">{{ $announcement->created_at->format('M d, Y') }}</span>
        </div>
        @empty
        <p class="text-gray-500">No announcements available</p>
        @endforelse
    </div>
</div>
@endsection
