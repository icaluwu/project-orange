<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'IcalCafe - Best Coffee & Pastry')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-[#FDF8F6]">
    
    <!-- Navbar -->
    <nav class="bg-brand-dark text-brand-light shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 text-2xl font-bold font-serif tracking-wider hover:text-white transition">
                        <img src="{{ asset('assets/icalcafe.png') }}" alt="IcalCafe Logo" class="h-12 w-auto object-contain bg-white/10 rounded-full p-1">
                        <span>IcalCafe</span>
                    </a>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-white transition {{ request()->routeIs('home') ? 'font-bold underline' : '' }}">Home</a>
                    <a href="{{ route('about') }}" class="hover:text-white transition {{ request()->routeIs('about') ? 'font-bold underline' : '' }}">About</a>
                    <a href="{{ route('menu') }}" class="hover:text-white transition {{ request()->routeIs('menu') ? 'font-bold underline' : '' }}">Menu</a>
                    <a href="{{ route('blog.index') }}" class="hover:text-white transition {{ request()->routeIs('blog.*') ? 'font-bold underline' : '' }}">Blog</a>
                    <a href="{{ route('contact') }}" class="hover:text-white transition {{ request()->routeIs('contact') ? 'font-bold underline' : '' }}">Contact</a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-brand-light hover:text-white focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-brand-dark pb-4">
            <a href="{{ route('home') }}" class="block py-2 px-4 hover:bg-[#5a3536]">Home</a>
            <a href="{{ route('about') }}" class="block py-2 px-4 hover:bg-[#5a3536]">About</a>
            <a href="{{ route('menu') }}" class="block py-2 px-4 hover:bg-[#5a3536]">Menu</a>
            <a href="{{ route('blog.index') }}" class="block py-2 px-4 hover:bg-[#5a3536]">Blog</a>
            <a href="{{ route('contact') }}" class="block py-2 px-4 hover:bg-[#5a3536]">Contact</a>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-brand-dark text-brand-light mt-12">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('assets/icalcafe.png') }}" alt="IcalCafe Logo" class="h-10 w-auto bg-white/10 rounded-full p-1">
                        <h3 class="text-xl font-bold font-serif">IcalCafe</h3>
                    </div>
                    <p class="text-sm opacity-80 leading-relaxed">
                        Serving the best coffee and pastries since 2024. 
                        Made with love and passion to brighten your day.
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 font-serif">Quick Links</h3>
                    <ul class="space-y-2 text-sm opacity-80">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition"><i class="fas fa-chevron-right text-xs mr-2"></i>Home</a></li>
                        <li><a href="{{ route('menu') }}" class="hover:text-white transition"><i class="fas fa-chevron-right text-xs mr-2"></i>Menu</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition"><i class="fas fa-chevron-right text-xs mr-2"></i>Blog</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition"><i class="fas fa-chevron-right text-xs mr-2"></i>Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 font-serif">Connect</h3>
                    <div class="flex space-x-4 text-xl">
                        <a href="#" class="hover:text-white transition transform hover:scale-110"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="hover:text-white transition transform hover:scale-110"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="hover:text-white transition transform hover:scale-110"><i class="fab fa-twitter"></i></a>
                    </div>
                    <div class="mt-4 text-sm opacity-80">
                        <p><i class="fas fa-envelope mr-2"></i> hello@icalcafe.com</p>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-[#5a3536] pt-8 text-center text-sm opacity-60">
                &copy; {{ date('Y') }} IcalCafe. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
