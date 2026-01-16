@extends('layouts.app')

@section('title', 'Classes')
@section('page-title', 'Classes Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <form action="{{ route('admin.classes.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="name" placeholder="Class name" class="px-4 py-2 border rounded" required>
            <input type="text" name="section" placeholder="Section" class="px-4 py-2 border rounded">
            <input type="number" name="capacity" placeholder="Capacity" class="px-4 py-2 border rounded" min="1" value="50" required>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add Class</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($classes as $class)
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-2xl font-bold">{{ $class->name }} {{ $class->section ?? '' }}</h3>
        <p class="text-gray-600">Capacity: {{ $class->capacity }}</p>
        <p class="text-gray-600">Students: {{ $class->students_count ?? 0 }}</p>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('admin.classes.show', $class) }}" class="text-blue-600 hover:underline">View</a>
            <a href="{{ route('admin.classes.edit', $class) }}" class="text-green-600 hover:underline">Edit</a>
            <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete?')">Delete</button>
            </form>
        </div>
    </div>
    @empty
    <p class="col-span-3 text-gray-500">No classes found</p>
    @endforelse
</div>

{{ $classes->links() }}
@endsection
