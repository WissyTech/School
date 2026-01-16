@extends('layouts.landing')

@section('content')
<!-- Hero Section -->
<section class="pt-32 pb-24 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-blue-500/10 rounded-full -top-48 -right-48 blur-3xl"></div>
        <div class="absolute w-96 h-96 bg-blue-500/5 rounded-full bottom-0 -left-48 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="animate-fade-in-up">
                <div class="mb-6">
                    <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-300 text-sm font-medium">
                        ✨ The School Management Platform African Schools Need
                    </span>
                </div>
                <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                    Manage Your School
                    <span class="bg-gradient-to-r from-blue-400 to-blue-600 bg-clip-text text-transparent"> Smarter</span>
                </h1>
                <p class="text-xl text-slate-300 mb-8 leading-relaxed max-w-lg">
                    Scolarstica streamlines every aspect of school management with powerful, affordable tools built specifically for African schools.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('school-setup.plans') }}" class="px-8 py-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 transform hover:scale-105 text-center">
                        Get Started Free
                    </a>
                    <a href="{{ route('landing.pricing') }}" class="px-8 py-4 border border-slate-600 text-white font-semibold rounded-lg hover:bg-slate-800 hover:border-slate-500 transition-all duration-300 text-center">
                        View Pricing
                    </a>
                </div>
            </div>

            <!-- Right Image/Illustration -->
            <div class="animate-fade-in-up" style="animation-delay: 0.1s">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-2xl blur-2xl"></div>
                    <div class="relative bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-2xl p-8">
                        <div class="space-y-4">
                            <div class="h-12 bg-gradient-to-r from-blue-500/30 to-transparent rounded-lg"></div>
                            <div class="h-32 bg-gradient-to-r from-blue-500/20 to-transparent rounded-lg"></div>
                            <div class="h-8 bg-gradient-to-r from-blue-500/20 to-transparent rounded-lg w-2/3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-4">Powerful Features</h2>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Everything you need to manage your school efficiently and securely</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 bg-white">
                <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    👥
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Student Management</h3>
                <p class="text-slate-600">Track student records, admissions, attendance, and performance all in one secure platform.</p>
            </div>

            <!-- Feature 2 -->
            <div class="group p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 bg-white">
                <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    📊
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Results & Grades</h3>
                <p class="text-slate-600">Manage student results with automatic grade calculation and performance analytics.</p>
            </div>

            <!-- Feature 3 -->
            <div class="group p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 bg-white">
                <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    💰
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Fee Management</h3>
                <p class="text-slate-600">Streamline fee collection, track payments, and manage financial records effortlessly.</p>
            </div>

            <!-- Feature 4 -->
            <div class="group p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 bg-white">
                <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    📚
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Classes & Subjects</h3>
                <p class="text-slate-600">Organize classes, assign subjects, and manage teacher schedules with ease.</p>
            </div>

            <!-- Feature 5 -->
            <div class="group p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 bg-white">
                <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    📢
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Announcements</h3>
                <p class="text-slate-600">Communicate important updates to students and parents instantly and securely.</p>
            </div>

            <!-- Feature 6 -->
            <div class="group p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 bg-white">
                <div class="w-12 h-12 rounded-lg bg-cyan-100 text-cyan-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    ✔️
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Attendance Tracking</h3>
                <p class="text-slate-600">Track daily attendance, generate reports, and identify patterns automatically.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Preview Section -->
<section class="py-24 bg-gradient-to-br from-slate-50 to-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-4">Simple, Transparent Pricing</h2>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Choose the plan that fits your school's needs</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Basic Plan -->
            <div class="group bg-white rounded-xl border border-slate-200 p-8 hover:shadow-lg transition-all duration-300">
                <h3 class="text-2xl font-bold text-slate-900 mb-2">Basic</h3>
                <p class="text-slate-600 mb-6">Perfect for small schools</p>
                <div class="mb-6">
                    <span class="text-4xl font-bold text-slate-900">₦150</span>
                    <span class="text-slate-600">/year</span>
                </div>
                <button class="w-full py-3 rounded-lg bg-slate-100 text-slate-900 font-semibold hover:bg-slate-200 transition-colors mb-8">
                    Choose Plan
                </button>
                <ul class="space-y-3 text-slate-600 text-sm">
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Up to 200 students</li>
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> 20 teachers</li>
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Basic reports</li>
                    <li class="flex items-center"><span class="text-slate-300 mr-2">✗</span> API access</li>
                </ul>
            </div>

            <!-- Standard Plan (Popular) -->
            <div class="group bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl border-2 border-blue-500 p-8 transform scale-105 shadow-2xl">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-4 py-1 rounded-full text-sm font-bold">POPULAR</span>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Standard</h3>
                <p class="text-blue-100 mb-6">Great for growing schools</p>
                <div class="mb-6">
                    <span class="text-4xl font-bold text-white">₦300</span>
                    <span class="text-blue-100">/year</span>
                </div>
                <button class="w-full py-3 rounded-lg bg-white text-blue-600 font-semibold hover:bg-blue-50 transition-colors mb-8">
                    Choose Plan
                </button>
                <ul class="space-y-3 text-blue-50 text-sm">
                    <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> Up to 1,000 students</li>
                    <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> 100 teachers</li>
                    <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> Advanced reports</li>
                    <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> API access</li>
                </ul>
            </div>

            <!-- Premium Plan -->
            <div class="group bg-white rounded-xl border border-slate-200 p-8 hover:shadow-lg transition-all duration-300">
                <h3 class="text-2xl font-bold text-slate-900 mb-2">Premium</h3>
                <p class="text-slate-600 mb-6">For large institutions</p>
                <div class="mb-6">
                    <span class="text-4xl font-bold text-slate-900">₦500+</span>
                    <span class="text-slate-600">/year</span>
                </div>
                <button class="w-full py-3 rounded-lg bg-slate-100 text-slate-900 font-semibold hover:bg-slate-200 transition-colors mb-8">
                    Choose Plan
                </button>
                <ul class="space-y-3 text-slate-600 text-sm">
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited students</li>
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited teachers</li>
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Mobile app</li>
                    <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Dedicated support</li>
                </ul>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('landing.pricing') }}" class="inline-block text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                View full pricing details →
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-blue-700">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Transform Your School?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">Join hundreds of schools across Africa using Scolarstica to streamline their operations.</p>
        <a href="{{ route('school-setup.plans') }}" class="inline-block px-8 py-4 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105">
            Start Your Free Setup Now
        </a>
    </div>
</section>
@endsection
