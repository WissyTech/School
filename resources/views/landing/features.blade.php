@extends('layouts.landing')

@section('content')
<!-- Hero Section -->
<section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-green-500/10 rounded-full -top-48 -right-48 blur-3xl"></div>
        <div class="absolute w-96 h-96 bg-green-500/5 rounded-full bottom-0 -left-48 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
            Powerful Features for
            <span class="bg-gradient-to-r from-green-400 to-green-600 bg-clip-text text-transparent"> Modern Schools</span>
        </h1>
        <p class="text-xl text-slate-300 max-w-2xl mx-auto">Everything you need to manage your school efficiently, securely, and affordably</p>
    </div>
</section>

<!-- Core Features Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <!-- Left Column -->
            <div class="space-y-8">
                <!-- Feature 1 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                👥
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Complete Student Management</h3>
                            <p class="text-slate-600">Manage student records, admissions, personal information, health records, and emergency contacts in one centralized system.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                📊
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Results & Grades</h3>
                            <p class="text-slate-600">Upload and manage student results efficiently. Teachers input grades with automatic calculation, analytics, and performance tracking.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                💰
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Fee Management</h3>
                            <p class="text-slate-600">Track school fees, manage payments, generate receipts, and create comprehensive financial reports all in one place.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                📚
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Class Organization</h3>
                            <p class="text-slate-600">Create classes, assign subjects to teachers, manage schedules, and monitor class performance with detailed analytics.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-8">
                <!-- Feature 5 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                👨‍🏫
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Teacher Management</h3>
                            <p class="text-slate-600">Manage teacher profiles, qualifications, employment details, and subject assignments from a comprehensive dashboard.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-cyan-100 text-cyan-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                📢
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Announcements</h3>
                            <p class="text-slate-600">Send instant announcements to students, teachers, and parents. Categorize messages and set expiry dates for timely communication.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 7 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-teal-100 text-teal-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                ✓
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Attendance Tracking</h3>
                            <p class="text-slate-600">Record daily attendance, generate detailed reports, and monitor student punctuality and presence patterns automatically.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 8 -->
                <div class="group">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                📅
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Academic Sessions</h3>
                            <p class="text-slate-600">Organize academic sessions and terms, manage schedules, and set current session for streamlined result uploads.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Features Grid -->
<section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Additional Capabilities</h2>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Advanced features that set us apart from other school management systems</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature Card 1 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    🔐
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Enterprise Security</h3>
                <p class="text-slate-600 text-sm">Enterprise-grade encryption and security protocols protect your school's sensitive data</p>
            </div>

            <!-- Feature Card 2 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-green-500 hover:shadow-lg hover:shadow-green-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    📱
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Mobile Responsive</h3>
                <p class="text-slate-600 text-sm">Access from any device on iOS, Android, or desktop with full feature parity</p>
            </div>

            <!-- Feature Card 3 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    ⚡
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Lightning Fast</h3>
                <p class="text-slate-600 text-sm">Optimized performance for seamless operation with instant data loading</p>
            </div>

            <!-- Feature Card 4 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-orange-500 hover:shadow-lg hover:shadow-orange-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    🌐
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Custom Domain</h3>
                <p class="text-slate-600 text-sm">Use your own domain name for your school website and email communications</p>
            </div>

            <!-- Feature Card 5 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-red-500 hover:shadow-lg hover:shadow-red-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    📊
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Advanced Reports</h3>
                <p class="text-slate-600 text-sm">Generate comprehensive reports with custom filters, exports, and analytics</p>
            </div>

            <!-- Feature Card 6 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-cyan-500 hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    🔄
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Real-time Sync</h3>
                <p class="text-slate-600 text-sm">All data syncs in real-time across all devices and users</p>
            </div>

            <!-- Feature Card 7 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-teal-500 hover:shadow-lg hover:shadow-teal-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    💬
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">24/7 Support</h3>
                <p class="text-slate-600 text-sm">Dedicated support team available to help you whenever you need</p>
            </div>

            <!-- Feature Card 8 -->
            <div class="group bg-white p-8 rounded-xl border border-slate-200 hover:border-indigo-500 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-3xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                    🚀
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Regular Updates</h3>
                <p class="text-slate-600 text-sm">New features and improvements rolled out regularly based on user feedback</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-blue-700">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Ready to Experience All These Features?</h2>
        <p class="text-xl text-blue-100 mb-8">Start your free trial today and see how Scolarstica can transform your school.</p>
        <a href="{{ route('school-setup.plans') }}" class="inline-block px-8 py-4 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105">
            Explore All Features
        </a>
    </div>
</section>
@endsection
