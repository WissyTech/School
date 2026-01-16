@extends('layouts.landing')

@section('content')
<!-- Hero Section -->
<section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-blue-500/10 rounded-full -top-48 -right-48 blur-3xl"></div>
        <div class="absolute w-96 h-96 bg-blue-500/5 rounded-full bottom-0 -left-48 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
            Simple, Transparent
            <span class="bg-gradient-to-r from-blue-400 to-blue-600 bg-clip-text text-transparent"> Pricing</span>
        </h1>
        <p class="text-xl text-slate-300 max-w-2xl mx-auto">Choose the plan that fits your school's needs. No hidden fees, no surprises.</p>
    </div>
</section>

<!-- Pricing Cards -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($plans as $plan)
            <div class="group relative rounded-2xl transition-all duration-300 {{ $loop->index === 1 ? 'md:scale-105' : '' }}" style="{{ $loop->index === 1 ? 'z-index: 10;' : '' }}">
                <!-- Pricing Card -->
                <div class="relative h-full bg-white rounded-2xl border {{ $loop->index === 1 ? 'border-blue-500 shadow-2xl shadow-blue-500/20' : 'border-slate-200' }} p-8">
                    <!-- Popular Badge -->
                    @if($loop->index === 1)
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-4 py-1 rounded-full text-sm font-bold">MOST POPULAR</span>
                    </div>
                    @endif

                    <!-- Plan Name -->
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">{{ $plan->name }}</h3>
                    <p class="text-slate-600 mb-6 h-12">{{ $plan->description }}</p>

                    <!-- Price -->
                    <div class="mb-8 pb-8 border-b border-slate-200">
                        <span class="text-5xl font-bold text-slate-900">₦{{ number_format($plan->price_naira, 0) }}</span>
                        <span class="text-slate-600 text-lg">/year</span>
                    </div>

                    <!-- CTA Button -->
                    <a href="{{ route('school-setup.register', $plan->slug) }}" class="w-full block text-center py-3 rounded-lg font-semibold mb-8 transition-all duration-300 {{ $loop->index === 1 ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:shadow-lg hover:shadow-blue-500/30 hover:scale-105' : 'bg-slate-100 text-slate-900 hover:bg-slate-200' }}">
                        Get Started
                    </a>

                    <!-- Features List -->
                    <div class="space-y-4">
                        <h4 class="font-bold text-slate-900 text-sm uppercase tracking-wide">What's Included</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Up to <strong class="text-slate-900">{{ $plan->max_students }}</strong> students</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600"><strong class="text-slate-900">{{ $plan->max_teachers }}</strong> teacher accounts</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600"><strong class="text-slate-900">{{ $plan->max_classes }}</strong> classes</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Student results & grades</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Attendance tracking</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Fee management</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Announcements</span>
                            </li>
                            @if($plan->has_reports)
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Advanced reports & analytics</span>
                            </li>
                            @endif
                            @if($plan->has_api)
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">REST API access</span>
                            </li>
                            @endif
                            @if($plan->has_mobile_app)
                            <li class="flex items-start">
                                <span class="text-green-500 mr-3 text-lg flex-shrink-0">✓</span>
                                <span class="text-slate-600">Mobile app access</span>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Comparison Table -->
        <div class="mt-20 pt-12 border-t border-slate-200">
            <h3 class="text-3xl font-bold text-slate-900 mb-8 text-center">Detailed Comparison</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="text-left py-4 px-6 font-semibold text-slate-900">Feature</th>
                            @foreach($plans as $plan)
                            <th class="text-center py-4 px-6 font-semibold text-slate-900">{{ $plan->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-slate-100">
                            <td class="py-4 px-6 text-slate-900 font-medium">Max Students</td>
                            @foreach($plans as $plan)
                            <td class="text-center py-4 px-6 text-slate-600">{{ $plan->max_students }}</td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-4 px-6 text-slate-900 font-medium">Teacher Accounts</td>
                            @foreach($plans as $plan)
                            <td class="text-center py-4 px-6 text-slate-600">{{ $plan->max_teachers }}</td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-4 px-6 text-slate-900 font-medium">Classes</td>
                            @foreach($plans as $plan)
                            <td class="text-center py-4 px-6 text-slate-600">{{ $plan->max_classes }}</td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-4 px-6 text-slate-900 font-medium">Advanced Reports</td>
                            @foreach($plans as $plan)
                            <td class="text-center py-4 px-6 text-slate-600">{{ $plan->has_reports ? '✓' : '✗' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="py-4 px-6 text-slate-900 font-medium">API Access</td>
                            @foreach($plans as $plan)
                            <td class="text-center py-4 px-6 text-slate-600">{{ $plan->has_api ? '✓' : '✗' }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center text-slate-900 mb-16">Frequently Asked Questions</h2>

        <div class="space-y-6">
            <!-- FAQ Item 1 -->
            <div class="bg-white rounded-xl p-8 border border-slate-200 hover:border-blue-500 transition-colors">
                <h3 class="text-lg font-bold text-slate-900 mb-3">Can I upgrade my plan later?</h3>
                <p class="text-slate-600">Yes! You can upgrade or downgrade your plan anytime. If you upgrade, your subscription will be prorated based on your usage for the current period.</p>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-white rounded-xl p-8 border border-slate-200 hover:border-blue-500 transition-colors">
                <h3 class="text-lg font-bold text-slate-900 mb-3">What payment methods do you accept?</h3>
                <p class="text-slate-600">We accept credit cards, debit cards, bank transfers, and USSD transfers for maximum convenience. All payments are secured with industry-standard encryption.</p>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-white rounded-xl p-8 border border-slate-200 hover:border-blue-500 transition-colors">
                <h3 class="text-lg font-bold text-slate-900 mb-3">Is there a free trial?</h3>
                <p class="text-slate-600">Yes! We offer a 14-day free trial for all plans. No credit card required to start. Contact us to discuss a personalized trial for your school's specific needs.</p>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-white rounded-xl p-8 border border-slate-200 hover:border-blue-500 transition-colors">
                <h3 class="text-lg font-bold text-slate-900 mb-3">Do you offer onboarding support?</h3>
                <p class="text-slate-600">Absolutely! All plans include comprehensive onboarding, staff training, and dedicated support. Our support team is available to help you get the most out of Scolarstica.</p>
            </div>

            <!-- FAQ Item 5 -->
            <div class="bg-white rounded-xl p-8 border border-slate-200 hover:border-blue-500 transition-colors">
                <h3 class="text-lg font-bold text-slate-900 mb-3">What if I need more students or teachers?</h3>
                <p class="text-slate-600">Simply upgrade to a higher plan or contact our sales team for a custom plan tailored to your school's needs. We're flexible and want to support your school's growth.</p>
            </div>

            <!-- FAQ Item 6 -->
            <div class="bg-white rounded-xl p-8 border border-slate-200 hover:border-blue-500 transition-colors">
                <h3 class="text-lg font-bold text-slate-900 mb-3">What happens if I cancel?</h3>
                <p class="text-slate-600">You can cancel anytime with no penalties. Your data remains accessible for 30 days after cancellation so you can export your records.</p>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="mt-16 p-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl text-center text-white">
            <h3 class="text-2xl font-bold mb-3">Still have questions?</h3>
            <p class="mb-6 text-blue-100">Our team is here to help. Get in touch with us today!</p>
            <a href="{{ route('landing.contact') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition-all duration-300">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection
