<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found | Banking Coaching</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#1ab69d',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#111212',
                        },
                        secondary: {
                            500: '#ee4a62',
                        }
                    },
                    fontFamily: {
                        sans: ['"Hind Siliguri"', 'sans-serif'],
                        heading: ['"Hind Siliguri"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .bg-mesh {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(26, 182, 157, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(238, 74, 98, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(26, 182, 157, 0.1) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(238, 74, 98, 0.15) 0px, transparent 50%);
        }
    </style>
    @include('partials.tracking-scripts')
</head>

<body class="font-sans antialiased text-gray-900 bg-mesh min-h-screen flex flex-col">
    @include('partials.tracking-noscript')
    <!-- Mini Header -->
    <header class="bg-white shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-2">
                <div
                    class="w-10 h-10 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-primary-950 font-heading">BankingCoaching</span>
            </a>
            <a href="/" class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors">
                Back to Home
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full text-center">
            <div class="relative inline-block">
                <h1
                    class="text-[120px] sm:text-[180px] font-extrabold text-transparent bg-clip-text bg-gradient-to-br from-primary-500 to-secondary-500 leading-none select-none font-heading">
                    404
                </h1>
                <div class="absolute inset-0 flex items-center justify-center -rotate-6">
                    <span class="bg-primary-950 text-white px-4 py-1.5 rounded-lg text-lg font-bold shadow-xl">
                        Lost in Space?
                    </span>
                </div>
            </div>

            <h2 class="mt-8 text-3xl sm:text-4xl font-bold text-gray-900 font-heading">
                Oops! This resonance is missing.
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-lg mx-auto leading-relaxed">
                The page you're looking for either moved, changed its name, or simply doesn't exist anymore in our
                banking universe.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/"
                    class="px-8 py-4 bg-primary-500 text-white rounded-xl font-bold shadow-lg shadow-primary-500/30 hover:bg-primary-600 transition-all duration-300 transform hover:-translate-y-1">
                    Return to Home
                </a>
                <a href="/courses"
                    class="px-8 py-4 bg-white text-primary-600 border-2 border-primary-500 rounded-xl font-bold hover:bg-primary-50 transition-all duration-300 transform hover:-translate-y-1">
                    Explore Courses
                </a>
            </div>

            <!-- Helpful Links -->
            <div class="mt-16 pt-8 border-t border-gray-200">
                <p class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-6">Maybe try one of these?
                </p>
                <div class="flex flex-wrap justify-center gap-6 text-sm font-medium text-gray-500">
                    <a href="/about" class="hover:text-primary-500 transition-colors">About Us</a>
                    <a href="/contact" class="hover:text-primary-500 transition-colors">Contact Support</a>
                    <a href="/free-resources" class="hover:text-primary-500 transition-colors">Free Resources</a>
                    <a href="/order-check" class="hover:text-primary-500 transition-colors">Track Order</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Mini Footer -->
    <footer class="bg-primary-950 text-gray-400 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm">
                &copy; {{ date('Y') }} BankingCoaching. All rights reserved.
            </p>
        </div>
    </footer>
</body>

</html>