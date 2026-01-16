@extends('layouts.app')

@section('title', 'My Results')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Results</h1>
    
    @forelse($results as $session => $terms)
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h2 class="text-xl font-bold">{{ $session }}</h2>
            </div>
            
            @foreach($terms as $term => $termResults)
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">{{ $term }}</h3>
                    
                    <table class="min-w-full mb-4">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">CA (40)</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Exam (60)</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($termResults as $result)
                                <tr>
                                    <td class="px-4 py-3">{{ $result->subject->name }}</td>
                                    <td class="px-4 py-3 text-center">{{ $result->ca_score }}</td>
                                    <td class="px-4 py-3 text-center">{{ $result->exam_score }}</td>
                                    <td class="px-4 py-3 text-center font-bold">{{ $result->total }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 text-xs font-semibold rounded 
                                            @if($result->grade == 'A') bg-green-100 text-green-800
                                            @elseif($result->grade == 'B') bg-blue-100 text-blue-800
                                            @elseif($result->grade == 'C') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ $result->grade }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                        <div>
                            <span class="font-semibold">Total: </span>{{ $termResults->sum('total') }}
                        </div>
                        <div>
                            <span class="font-semibold">Average: </span>{{ round($termResults->avg('total'), 2) }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
            No results available yet
        </div>
    @endforelse
</div>
@endsection