@extends('layouts.app')

@section('title', 'Results')
@section('page-title', 'Results Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <a href="{{ route('admin.results.upload') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Upload Results</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left">Student</th>
                <th class="px-6 py-3 text-left">Subject</th>
                <th class="px-6 py-3 text-left">Term</th>
                <th class="px-6 py-3 text-left">Marks</th>
                <th class="px-6 py-3 text-left">Grade</th>
                <th class="px-6 py-3 text-left">Approved</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($results as $result)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">{{ $result->student->user->full_name }}</td>
                <td class="px-6 py-3">{{ $result->subject->name }}</td>
                <td class="px-6 py-3">{{ $result->term->name }}</td>
                <td class="px-6 py-3">{{ $result->marks }}</td>
                <td class="px-6 py-3"><span class="font-bold">{{ $result->grade }}</span></td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 text-xs rounded {{ $result->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $result->is_approved ? 'Yes' : 'Pending' }}
                    </span>
                </td>
                <td class="px-6 py-3 space-x-2">
                    @if(!$result->is_approved)
                    <form action="{{ route('admin.results.approve', $result) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="text-green-500">Approve</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-3 text-center text-gray-500">No results found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $results->links() }}
@endsection
