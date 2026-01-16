@extends('layouts.app')

@section('title', 'Sessions')
@section('page-title', 'Academic Sessions')

@section('content')
<div class="mb-6">
    <form action="{{ route('admin.sessions.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 mb-6">
        @csrf
        <h3 class="text-lg font-bold mb-4">Create New Session</h3>
        <div class="grid grid-cols-4 gap-4">
            <input type="text" name="name" placeholder="Session Name (e.g., 2024/2025)" class="border rounded px-3 py-2" required>
            <input type="date" name="start_date" class="border rounded px-3 py-2" required>
            <input type="date" name="end_date" class="border rounded px-3 py-2" required>
            <button type="submit" class="bg-blue-600 text-white rounded hover:bg-blue-700">Create</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Start Date</th>
                <th class="px-6 py-3 text-left">End Date</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">{{ $session->name }}</td>
                <td class="px-6 py-3">{{ $session->start_date->format('M d, Y') }}</td>
                <td class="px-6 py-3">{{ $session->end_date->format('M d, Y') }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded {{ $session->is_current ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $session->is_current ? 'Current' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-6 py-3 space-x-2">
                    <a href="{{ route('admin.sessions.terms.index', $session) }}" class="text-blue-500">Terms</a>
                    @if(!$session->is_current)
                    <form action="{{ route('admin.sessions.set-current', $session) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="text-green-500">Set Current</button>
                    </form>
                    @endif
                    <form action="{{ route('admin.sessions.destroy', $session) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-3 text-center text-gray-500">No sessions found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $sessions->links() }}
@endsection
