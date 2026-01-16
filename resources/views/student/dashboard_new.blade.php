@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-600 text-sm">Total Subjects</p>
        <p class="text-3xl font-bold">{{ $stats['total_subjects'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-600 text-sm">Attendance</p>
        <p class="text-3xl font-bold">{{ $stats['attendance_percentage'] }}%</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-600 text-sm">Total Fees</p>
        <p class="text-3xl font-bold">{{ $stats['total_fees'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-600 text-sm">Fees Paid</p>
        <p class="text-3xl font-bold">{{ $stats['fees_paid'] }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Quick Links</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('student.results') }}" class="bg-blue-500 text-white p-4 rounded text-center">View Results</a>
        <a href="{{ route('student.attendance') }}" class="bg-green-500 text-white p-4 rounded text-center">Attendance</a>
        <a href="{{ route('student.fees') }}" class="bg-yellow-500 text-white p-4 rounded text-center">Fees</a>
        <a href="{{ route('home') }}" class="bg-purple-500 text-white p-4 rounded text-center">Home</a>
    </div>
</div>
@endsection
