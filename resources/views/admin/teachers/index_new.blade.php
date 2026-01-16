@extends('layouts.admin')

@section('title', 'Teachers')
@section('page-title', 'Teachers Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <a href="{{ route('admin.teachers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add Teacher</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Employee ID</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachers as $teacher)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">{{ $teacher->user->full_name }}</td>
                <td class="px-6 py-3">{{ $teacher->user->email }}</td>
                <td class="px-6 py-3">{{ $teacher->employee_id }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded {{ $teacher->user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $teacher->user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-6 py-3 space-x-2">
                    <a href="{{ route('admin.teachers.show', $teacher) }}" class="text-blue-500">View</a>
                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-green-500">Edit</a>
                    <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-3 text-center text-gray-500">No teachers found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $teachers->links() }}
@endsection
