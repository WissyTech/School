@extends('layouts.school-setup')

@section('title', 'Select Your Plan')

@section('content')
<div class="setup-card">
    <h1 class="text-3xl font-bold mb-8 text-center">Get Started with Scolarstica</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $plan)
        <a href="{{ route('school-setup.register', $plan->slug) }}" class="border-2 rounded-lg p-6 text-center hover:border-blue-600 hover:shadow-lg transition cursor-pointer" style="{{ $loop->index === 1 ? 'border-color: #667eea; background: #f0f4ff;' : 'border-color: #e5e7eb;' }}">
            <h3 class="text-2xl font-bold mb-2">{{ $plan->name }}</h3>
            <div class="mb-4">
                <span class="text-4xl font-bold text-blue-600">₦{{ number_format($plan->price_naira, 0) }}</span>
                <span class="text-gray-600">/year</span>
            </div>
            <p class="text-gray-600 mb-4">{{ $plan->description }}</p>
            <div class="space-y-2 text-left">
                <p>👥 {{ $plan->max_students }} students</p>
                <p>👨‍🏫 {{ $plan->max_teachers }} teachers</p>
                <p>📚 {{ $plan->max_classes }} classes</p>
            </div>
            <button class="w-full mt-6 bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700">Choose This Plan</button>
        </a>
        @endforeach
    </div>

    <p class="text-center text-gray-600 mt-8 text-sm">
        Have questions? <a href="{{ route('landing.contact') }}" class="text-blue-600 hover:underline">Contact us</a>
    </p>
</div>
@endsection
