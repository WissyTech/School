@extends('layouts.app')

@section('title', 'Parent Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Parent Dashboard</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($children as $child)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-indigo-600 p-4">
                    <h3 class="text-white text-xl font-bold">{{ $child->user->full_name }}</h3>
                    <p class="text-indigo-100 text-sm">{{ $child->class->name }} {{ $child->class->section }}</p>
                </div>
                
                <div class="p-4 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Admission No:</span>
                        <span class="font-semibold">{{ $child->admission_number }}</span>
                    </div>
                    
                    <div class="pt-4 border-t space-y-2">
                        <a href="{{ route('parent.child.results', $child) }}" class="block w-full px-4 py-2 bg-indigo-600 text-white text-center rounded hover:bg-indigo-700">
                            <i class="fas fa-chart-line mr-2"></i> View Results
                        </a>
                        <a href="{{ route('parent.child.fees', $child) }}" class="block w-full px-4 py-2 bg-green-600 text-white text-center rounded hover:bg-green-700">
                            <i class="fas fa-money-bill mr-2"></i> View Fees
                        </a>
                        <a href="{{ route('parent.child.attendance', $child) }}" class="block w-full px-4 py-2 bg-purple-600 text-white text-center rounded hover:bg-purple-700">
                            <i class="fas fa-calendar-check mr-2"></i> View Attendance
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="mt-8 bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Recent Announcements</h2>
        @forelse($announcements as $announcement)
            <div class="border-b py-4 last:border-b-0">
                <h3 class="font-semibold text-lg">{{ $announcement->title }}</h3>
                <p class="text-gray-600 mt-2">{{ $announcement->content }}</p>
                <p class="text-sm text-gray-400 mt-2">{{ $announcement->created_at->format('M d, Y') }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">No announcements</p>
        @endforelse
    </div>
</div>
@endsection
