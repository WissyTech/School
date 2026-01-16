@extends('layouts.app')

@section('title', 'Parent Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Your Children</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($children as $child)
        <div class="border rounded-lg p-4">
            <h3 class="text-xl font-bold">{{ $child->user->full_name }}</h3>
            <p class="text-gray-600">Class: {{ $child->class->name }}</p>
            <p class="text-gray-600">Admission #: {{ $child->admission_number }}</p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('parent.child.results', $child->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded">Results</a>
                <a href="{{ route('parent.child.fees', $child->id) }}" class="bg-green-500 text-white px-4 py-2 rounded">Fees</a>
                <a href="{{ route('parent.child.attendance', $child->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Attendance</a>
            </div>
        </div>
        @empty
        <p class="text-gray-500">No children found</p>
        @endforelse
    </div>
</div>
@endsection
