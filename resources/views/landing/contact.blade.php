@extends('layouts.landing')

@section('content')
<!-- Hero Section -->
<section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-orange-500/10 rounded-full -top-48 -right-48 blur-3xl"></div>
        <div class="absolute w-96 h-96 bg-orange-500/5 rounded-full bottom-0 -left-48 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
            Get in
            <span class="bg-gradient-to-r from-orange-400 to-orange-600 bg-clip-text text-transparent"> Touch</span>
        </h1>
        <p class="text-xl text-slate-300 max-w-2xl mx-auto">We'd love to hear from you. Let's talk about how Scolarstica can help your school succeed.</p>
    </div>
</section>

<!-- Contact Content -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-12">Contact Information</h2>
                
                <div class="space-y-8">
                    <!-- Email -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                                📧
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 mb-2">Email</h3>
                            <p class="text-slate-600">info@scolarstica.com</p>
                            <p class="text-slate-600">support@scolarstica.com</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-xl">
                                📞
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 mb-2">Phone</h3>
                            <p class="text-slate-600">+234 (XXX) XXX XXXX</p>
                            <p class="text-sm text-slate-500 mt-1">Available during business hours</p>
                        </div>
                    </div>

                    <!-- Business Hours -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                                🕐
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 mb-2">Business Hours</h3>
                            <p class="text-slate-600">Monday - Friday: 9:00 AM - 6:00 PM WAT</p>
                            <p class="text-slate-600">Saturday: 10:00 AM - 2:00 PM WAT</p>
                            <p class="text-slate-600">Sunday: Closed</p>
                        </div>
                    </div>

                    <!-- Response Time -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xl">
                                ⚡
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 mb-2">Response Time</h3>
                            <p class="text-slate-600">We typically respond within 24 hours</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-8">Send us a Message</h2>
                
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-slate-900 font-semibold mb-2">Name *</label>
                        <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-slate-900 font-semibold mb-2">Email *</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-slate-900 font-semibold mb-2">School Name</label>
                        <input type="text" name="school_name" class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-slate-900 font-semibold mb-2">Subject *</label>
                        <select name="subject" required class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 transition-all">
                            <option value="">Select a subject...</option>
                            <option value="general">General Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="sales">Sales Inquiry</option>
                            <option value="partnership">Partnership Opportunity</option>
                            <option value="feedback">Feedback</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-slate-900 font-semibold mb-2">Message *</label>
                        <textarea name="message" rows="5" required class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10 transition-all resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold py-3 rounded-lg hover:shadow-lg hover:shadow-orange-500/30 transition-all duration-300 hover:scale-105">
                        Send Message
                    </button>
                </form>

                <p class="text-sm text-slate-500 text-center mt-4">We'll respond to your inquiry as soon as possible</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Frequently Asked Questions</h2>
            <p class="text-xl text-slate-600">Can't find your answer? Reach out to us above</p>
        </div>

        <div class="space-y-4">
            <!-- FAQ 1 -->
            <details class="group bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-orange-500 transition-colors cursor-pointer">
                <summary class="flex items-center justify-between p-6 font-bold text-slate-900 select-none">
                    How long does it take to set up Scolarstica?
                    <span class="text-2xl group-open:rotate-180 transition-transform">+</span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 border-t border-slate-100">
                    Most schools are up and running within 24 hours. Our dedicated onboarding team will guide you through the entire setup process step-by-step, ensuring everything is configured correctly.
                </div>
            </details>

            <!-- FAQ 2 -->
            <details class="group bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-orange-500 transition-colors cursor-pointer">
                <summary class="flex items-center justify-between p-6 font-bold text-slate-900 select-none">
                    Do you provide training for teachers and staff?
                    <span class="text-2xl group-open:rotate-180 transition-transform">+</span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 border-t border-slate-100">
                    Yes! We provide comprehensive training for administrators, teachers, and staff. We also offer extensive video tutorials, documentation, and webinars to help everyone get up to speed quickly.
                </div>
            </details>

            <!-- FAQ 3 -->
            <details class="group bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-orange-500 transition-colors cursor-pointer">
                <summary class="flex items-center justify-between p-6 font-bold text-slate-900 select-none">
                    Can you migrate our existing data to Scolarstica?
                    <span class="text-2xl group-open:rotate-180 transition-transform">+</span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 border-t border-slate-100">
                    Absolutely! Our team can help migrate your existing student records, teacher data, and other information to Scolarstica securely and accurately. We ensure zero data loss during the migration process.
                </div>
            </details>

            <!-- FAQ 4 -->
            <details class="group bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-orange-500 transition-colors cursor-pointer">
                <summary class="flex items-center justify-between p-6 font-bold text-slate-900 select-none">
                    Do you offer custom features or modifications?
                    <span class="text-2xl group-open:rotate-180 transition-transform">+</span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 border-t border-slate-100">
                    Yes! We offer custom development services for schools with unique requirements. Contact our team to discuss your specific needs, and we'll provide a tailored solution.
                </div>
            </details>

            <!-- FAQ 5 -->
            <details class="group bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-orange-500 transition-colors cursor-pointer">
                <summary class="flex items-center justify-between p-6 font-bold text-slate-900 select-none">
                    What happens to my data if I cancel my subscription?
                    <span class="text-2xl group-open:rotate-180 transition-transform">+</span>
                </summary>
                <div class="px-6 pb-6 text-slate-600 border-t border-slate-100">
                    Your data remains accessible for 30 days after cancellation, allowing you to export all your records. We believe in transparency and ensure you always have control of your information.
                </div>
            </details>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-orange-500 to-orange-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Still Have Questions?</h2>
        <p class="text-xl text-orange-100 mb-8">Our support team is here to help. Don't hesitate to reach out!</p>
        <a href="#" class="inline-block px-8 py-4 bg-white text-orange-600 font-bold rounded-lg hover:bg-orange-50 transition-all duration-300 transform hover:scale-105">
            Schedule a Demo
        </a>
    </div>
</section>
@endsection
