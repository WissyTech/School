@extends('layouts.landing')

@section('content')
<!-- Hero Section -->
<section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-purple-500/10 rounded-full -top-48 -right-48 blur-3xl"></div>
        <div class="absolute w-96 h-96 bg-purple-500/5 rounded-full bottom-0 -left-48 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
            About
            <span class="bg-gradient-to-r from-purple-400 to-purple-600 bg-clip-text text-transparent"> Scolarstica</span>
        </h1>
        <p class="text-xl text-slate-300 max-w-2xl mx-auto">Transforming school management for the digital age across Africa</p>
    </div>
</section>

<!-- Mission Section -->
<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-20">
            <span class="inline-flex items-center px-4 py-2 rounded-full bg-purple-100 text-purple-700 text-sm font-medium mb-6">
                Our Purpose
            </span>
            <h2 class="text-4xl font-bold text-slate-900 mb-6">We Believe Every School Deserves the Best</h2>
            <p class="text-xl text-slate-600 leading-relaxed">
                At Scolarstica, we believe that every school—regardless of size or location—deserves access to world-class management systems. Our mission is to simplify school operations, reduce administrative burden, and enable educators to focus on what matters most: student success and educational excellence.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h3 class="text-2xl font-bold text-slate-900 mb-4">Our Vision</h3>
                <p class="text-slate-600 leading-relaxed mb-6">
                    We envision a world where school management technology is accessible, affordable, and empowering for every educator across Africa and beyond.
                </p>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-slate-900 mb-4">Our Values</h3>
                <ul class="space-y-3 text-slate-600">
                    <li class="flex items-start gap-3">
                        <span class="text-purple-600 font-bold">•</span>
                        <span><strong>Innovation:</strong> Continuously improving our platform</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-purple-600 font-bold">•</span>
                        <span><strong>Accessibility:</strong> Making excellence affordable</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-purple-600 font-bold">•</span>
                        <span><strong>Reliability:</strong> 99.9% uptime guarantee</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-purple-600 font-bold">•</span>
                        <span><strong>Security:</strong> Protecting your data always</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Why Choose Scolarstica?</h2>
            <p class="text-xl text-slate-600">We're built differently—by educators, for educators</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Reason 1 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    🎯
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">User-Friendly</h3>
                <p class="text-slate-600">Intuitive interface designed specifically for educators, not IT specialists. Easy to learn and use.</p>
            </div>

            <!-- Reason 2 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    💰
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Affordable Pricing</h3>
                <p class="text-slate-600">Flexible pricing plans designed for schools of all sizes. No hidden costs or surprise fees.</p>
            </div>

            <!-- Reason 3 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    ✅
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Comprehensive</h3>
                <p class="text-slate-600">Everything your school needs in one integrated platform. No need for multiple tools.</p>
            </div>

            <!-- Reason 4 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    🛡️
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Secure & Reliable</h3>
                <p class="text-slate-600">Bank-level security with 99.9% uptime guarantee. Your data is always safe.</p>
            </div>

            <!-- Reason 5 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    📈
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Scalable</h3>
                <p class="text-slate-600">Grows with your school as you expand. Easily add more students and teachers.</p>
            </div>

            <!-- Reason 6 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-cyan-100 text-cyan-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    💬
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Great Support</h3>
                <p class="text-slate-600">Dedicated support team available 24/7 to help you succeed with Scolarstica.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-24 bg-gradient-to-br from-purple-500 to-purple-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">Trusted by Schools Across Africa</h2>
            <p class="text-xl text-purple-100">Join thousands of schools already using Scolarstica</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
            <div class="text-white">
                <div class="text-6xl font-bold mb-2">500+</div>
                <p class="text-xl text-purple-100">Schools using Scolarstica</p>
            </div>
            <div class="text-white">
                <div class="text-6xl font-bold mb-2">50K+</div>
                <p class="text-xl text-purple-100">Students managed daily</p>
            </div>
            <div class="text-white">
                <div class="text-6xl font-bold mb-2">99.9%</div>
                <p class="text-xl text-purple-100">Uptime guarantee</p>
            </div>
        </div>
    </div>
</section>

<!-- Commitment Section -->
<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-slate-900 mb-6">Our Commitment to You</h2>
        <p class="text-lg text-slate-600 leading-relaxed mb-8">
            We're committed to continuous improvement and innovation. We listen to our users, carefully consider your feedback, and regularly update our platform with new features that matter to schools like yours. Your success is our success, and we're here to support your mission of educational excellence.
        </p>
        <a href="{{ route('landing.contact') }}" class="inline-block px-8 py-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white font-bold rounded-lg hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300 transform hover:scale-105">
            Get in Touch
        </a>
    </div>
</section>
@endsection
