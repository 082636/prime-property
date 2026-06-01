<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f9f9f9] text-[#1a1c1c] selection:bg-[#ffdf9b] selection:text-[#251a00]">
    <header class="fixed top-0 w-full z-50 backdrop-blur-md bg-[#f9f9f9]/95 border-b border-[#c4c7c7] h-20 transition-all duration-300">
        <div class="flex justify-between items-center max-w-[1440px] mx-auto px-[48px] h-full">
            <a href="{{ route('home') }}" class="flex items-center gap-3 cursor-pointer active:opacity-70">
                <img src="{{ asset('logo-prime.jpeg') }}" alt="Prime Property" class="h-10 w-auto">
            </a>
            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-[12px] font-semibold tracking-[0.05em] uppercase transition-colors duration-300 {{ request()->routeIs('home') ? 'text-[#1a1a1a] border-b-2 border-[#1a1a1a] pb-1' : 'text-[#444748] hover:text-[#1a1a1a]' }}">Beranda</a>
                <a href="{{ route('listings') }}" class="text-[12px] font-semibold tracking-[0.05em] uppercase transition-colors duration-300 {{ request()->routeIs('listings') ? 'text-[#1a1a1a] border-b-2 border-[#1a1a1a] pb-1' : 'text-[#444748] hover:text-[#1a1a1a]' }}">Properti</a>
                <a href="{{ route('about') }}" class="text-[12px] font-semibold tracking-[0.05em] uppercase transition-colors duration-300 {{ request()->routeIs('about') ? 'text-[#1a1a1a] border-b-2 border-[#1a1a1a] pb-1' : 'text-[#444748] hover:text-[#1a1a1a]' }}">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="text-[12px] font-semibold tracking-[0.05em] uppercase transition-colors duration-300 {{ request()->routeIs('contact') ? 'text-[#1a1a1a] border-b-2 border-[#1a1a1a] pb-1' : 'text-[#444748] hover:text-[#1a1a1a]' }}">Kontak</a>
            </nav>
            <a href="{{ route('agent.login') }}" class="bg-[#1a1a1a] text-white px-6 py-2 text-[12px] font-semibold tracking-[0.05em] uppercase rounded transition-all hover:opacity-90 active:scale-95">Login Agent</a>
        </div>
    </header>

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="w-full py-10 bg-white border-t border-[#c4c7c7]">
        <div class="flex flex-col md:flex-row justify-between items-center px-[48px] max-w-[1440px] mx-auto gap-6">
            <div class="flex flex-col items-center md:items-start gap-1">
                <img src="{{ asset('logo-prime.jpeg') }}" alt="Prime Property" class="h-8 w-auto">
                <p class="text-[14px] text-[#444748] opacity-70">&copy; {{ date('Y') }} Prime Property Enterprise. All rights reserved.</p>
            </div>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="{{ route('home') }}" class="text-[14px] text-[#444748] hover:text-[#745b1b] transition-colors {{ request()->routeIs('home') ? 'text-[#1a1a1a] font-bold' : '' }}">Beranda</a>
                <a href="{{ route('listings') }}" class="text-[14px] text-[#444748] hover:text-[#745b1b] transition-colors {{ request()->routeIs('listings') ? 'text-[#1a1a1a] font-bold' : '' }}">Properti</a>
                <a href="{{ route('about') }}" class="text-[14px] text-[#444748] hover:text-[#745b1b] transition-colors {{ request()->routeIs('about') ? 'text-[#1a1a1a] font-bold' : '' }}">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="text-[14px] text-[#444748] hover:text-[#745b1b] transition-colors {{ request()->routeIs('contact') ? 'text-[#1a1a1a] font-bold' : '' }}">Kontak</a>
                <a href="#" class="text-[14px] text-[#444748] hover:text-[#745b1b] transition-colors">Privacy Policy</a>
                <a href="#" class="text-[14px] text-[#444748] hover:text-[#745b1b] transition-colors">Terms of Service</a>
            </div>
            <div class="flex gap-4">
                <a href="#" class="w-10 h-10 rounded-full border border-[#c4c7c7] flex items-center justify-center hover:bg-[#1a1a1a] hover:text-white transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-base">share</span>
                </a>
                <a href="mailto:info@primeproperty.com" class="w-10 h-10 rounded-full border border-[#c4c7c7] flex items-center justify-center hover:bg-[#1a1a1a] hover:text-white transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-base">mail</span>
                </a>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            var header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('shadow-sm');
            } else {
                header.classList.remove('shadow-sm');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
