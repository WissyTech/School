<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scolarstica - School Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #1e293b;
            --accent: #3b82f6;
            --accent-light: #60a5fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
        }

        /* Smooth animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.6s ease-out;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.6s ease-out;
        }

        /* Gradient backgrounds */
        .gradient-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }

        .gradient-dark {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-xl z-50 border-b border-slate-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('landing.index') }}" class="flex items-center space-x-3 group">
                    <div class="w-8 h-8 gradient-primary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">📚</span>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-slate-900 to-slate-600 bg-clip-text text-transparent hidden sm:inline">Scolarstica</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('landing.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">Home</a>
                    <a href="{{ route('landing.pricing') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">Pricing</a>
                    <a href="{{ route('landing.features') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">Features</a>
                    <a href="{{ route('landing.about') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">About</a>
                </div>

                <!-- CTA Button -->
                <a href="{{ route('school-setup.plans') }}" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white gradient-primary hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 transform hover:scale-105">
                    Get Started
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Footer Content -->
            <div class="py-16 grid grid-cols-1 md:grid-cols-5 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 gradient-primary rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">📚</span>
                        </div>
                        <span class="font-bold text-white">Scolarstica</span>
                    </div>
                    <p class="text-sm leading-relaxed">Empowering African schools with modern, affordable management technology.</p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Product</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('landing.features') }}" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="{{ route('landing.pricing') }}" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="{{ route('school-setup.plans') }}" class="hover:text-white transition-colors">Get Started</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Company</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('landing.about') }}" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('landing.contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Legal</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Privacy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Cookies</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm">Connect</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Twitter</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">LinkedIn</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">GitHub</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="py-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-slate-500">© 2024 Scolarstica. All rights reserved.</p>
                <p class="text-sm text-slate-500 mt-4 md:mt-0">Made with ❤️ for African Schools</p>
            </div>
        </div>
    </footer>
</body>
</html>
