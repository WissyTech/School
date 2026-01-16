@extends('layouts.app')

@section('title', 'My Results')
@section('page-title', 'Academic Results')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left">Subject</th>
                <th class="px-6 py-3 text-left">Term</th>
                <th class="px-6 py-3 text-left">Marks</th>
                <th class="px-6 py-3 text-left">Grade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($results as $result)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">{{ $result->subject->name }}</td>
                <td class="px-6 py-3">{{ $result->term->name }}</td>
                <td class="px-6 py-3">{{ $result->marks }}</td>
                <td class="px-6 py-3"><span class="font-bold text-lg">{{ $result->grade }}</span></td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-3 text-center text-gray-500">No results found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
