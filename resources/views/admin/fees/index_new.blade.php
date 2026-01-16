@extends('layouts.app')

@section('title', 'Fees')
@section('page-title', 'Fees Management')

@section('content')
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-bold mb-4">Bulk Create Fees</h3>
    <form action="{{ route('admin.fees.bulk-create') }}" method="POST" class="grid grid-cols-4 gap-4">
        @csrf
        <select name="term_id" class="border rounded px-3 py-2" required>
            <option>Select Term</option>
            @foreach(\App\Models\Term::all() as $term)
            <option value="{{ $term->id }}">{{ $term->name }}</option>
            @endforeach
        </select>
        <input type="text" name="fee_type" placeholder="Fee Type" class="border rounded px-3 py-2" required>
        <input type="number" name="amount" placeholder="Amount" class="border rounded px-3 py-2" step="0.01" required>
        <button type="submit" class="bg-blue-600 text-white rounded">Create</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left">Student</th>
                <th class="px-6 py-3 text-left">Fee Type</th>
                <th class="px-6 py-3 text-left">Amount</th>
                <th class="px-6 py-3 text-left">Paid</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fees as $fee)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-3">{{ $fee->student->user->full_name }}</td>
                <td class="px-6 py-3">{{ $fee->fee_type }}</td>
                <td class="px-6 py-3">{{ $fee->amount }}</td>
                <td class="px-6 py-3">{{ $fee->amount_paid }}</td>
                <td class="px-6 py-3"><span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">{{ $fee->status }}</span></td>
                <td class="px-6 py-3"><button class="text-green-500" onclick="alert('Add payment form')">Record Payment</button></td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-3 text-center text-gray-500">No fees found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $fees->links() }}
@endsection
