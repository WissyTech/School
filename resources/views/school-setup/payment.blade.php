@extends('layouts.school-setup')

@section('title', 'Payment')

@section('content')
<div class="setup-card">
    <h1 class="text-3xl font-bold mb-2 text-center">Complete Your Payment</h1>
    <p class="text-center text-gray-600 mb-8">{{ $registration->school_name }}</p>

    <div class="bg-blue-50 border-l-4 border-blue-600 p-4 mb-8">
        <p class="font-bold text-lg">₦{{ number_format($plan->price_naira, 0) }}</p>
        <p class="text-gray-600">{{ $plan->name }} Plan - Annual Subscription</p>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('school-setup.process-payment', $registration->id) }}" method="POST" class="space-y-4">
        @csrf

        <div class="form-group">
            <label>Payment Method *</label>
            <select name="payment_method" required>
                <option value="">Select payment method</option>
                <option value="card">Credit/Debit Card</option>
                <option value="bank_transfer">Bank Transfer</option>
                <option value="ussd">USSD</option>
            </select>
            @error('payment_method') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Amount to Pay (₦) *</label>
            <input type="number" name="amount_paid" value="{{ $plan->price_naira }}" min="{{ $plan->price_naira }}" step="0.01" required>
            @error('amount_paid') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
            <p class="text-sm text-gray-700">
                <strong>📢 Demo Mode:</strong> This is a demonstration. In production, this would connect to a payment gateway like Paystack or Flutterwave.
            </p>
        </div>

        <div class="btn-group">
            <a href="{{ route('school-setup.register', $plan->slug) }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Process Payment</button>
        </div>
    </form>

    <div class="mt-8 p-4 bg-gray-50 rounded">
        <h4 class="font-bold mb-2">Order Summary</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span>School Name:</span>
                <strong>{{ $registration->school_name }}</strong>
            </div>
            <div class="flex justify-between">
                <span>Plan:</span>
                <strong>{{ $plan->name }}</strong>
            </div>
            <div class="flex justify-between">
                <span>Duration:</span>
                <strong>1 Year</strong>
            </div>
            <div class="border-t pt-2 mt-2 flex justify-between font-bold">
                <span>Total:</span>
                <strong>₦{{ number_format($plan->price_naira, 0) }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection
