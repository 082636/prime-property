<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F5F5;
            -webkit-font-smoothing: antialiased;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e2e2;
            border-radius: 10px;
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }
    </style>
</head>
<body class="bg-[#F5F5F5] text-[#1a1c1c] overflow-hidden">
    <aside class="fixed left-0 top-0 h-full w-[280px] bg-[#f9f9f9] border-r border-[#c4c7c7] z-50 flex flex-col py-6 px-4">
        <div class="mb-8 px-1">
            <div class="flex items-center gap-4 mb-6">
                <span class="material-symbols-outlined text-[#1a1c1c] text-[24px]">domain</span>
                <span class="text-[18px] font-bold text-[#1a1c1c]" style="font-weight: 600;">Prime Property</span>
            </div>
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#e2e2e2] flex items-center justify-center text-sm font-semibold text-[#1a1c1c]">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <div>
                        <p class="text-[12px] font-semibold text-[#1a1c1c]" style="letter-spacing: 0.05em;">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-[#444748] uppercase tracking-widest font-bold">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </div>
        </div>

        @php
            $routeName = Route::currentRouteName();
            $isDashboard = $routeName === 'agent.dashboard';
            $isProperty = str_starts_with($routeName, 'agent.property.');
            $isCreate = $routeName === 'agent.property.create';
            $isContacts = str_starts_with($routeName, 'agent.contacts.');
            $isUsers = str_starts_with($routeName, 'agent.users.');
        @endphp
        <nav class="flex-1 space-y-1">
            <a href="{{ route('agent.dashboard') }}" class="flex items-center gap-4 px-4 py-3 transition-all duration-200 ease-in-out rounded-lg {{ $isDashboard ? 'bg-[#1c1b1b] text-white border-l-4 border-[#745b1b] rounded-r-lg' : 'text-[#444748] hover:bg-[#e8e8e8]' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="text-[12px] font-semibold" style="letter-spacing: 0.05em;">Dashboard</span>
            </a>
            <a href="{{ route('agent.property.index') }}" class="flex items-center gap-4 px-4 py-3 transition-all duration-200 ease-in-out rounded-lg {{ $isProperty && !$isCreate ? 'bg-[#1c1b1b] text-white border-l-4 border-[#745b1b] rounded-r-lg' : 'text-[#444748] hover:bg-[#e8e8e8]' }}">
                <span class="material-symbols-outlined">location_city</span>
                <span class="text-[12px] font-semibold" style="letter-spacing: 0.05em;">Properti</span>
            </a>
            @if(auth()->user()->isSuperadmin())
            <a href="{{ route('agent.property.create') }}" class="flex items-center gap-4 px-4 py-3 transition-all duration-200 ease-in-out rounded-lg {{ $isCreate ? 'bg-[#1c1b1b] text-white border-l-4 border-[#745b1b] rounded-r-lg' : 'text-[#444748] hover:bg-[#e8e8e8]' }}">
                <span class="material-symbols-outlined">add_box</span>
                <span class="text-[12px] font-semibold" style="letter-spacing: 0.05em;">Tambah Properti</span>
            </a>
            <a href="{{ route('agent.contacts.index') }}" class="flex items-center gap-4 px-4 py-3 transition-all duration-200 ease-in-out rounded-lg {{ $isContacts ? 'bg-[#1c1b1b] text-white border-l-4 border-[#745b1b] rounded-r-lg' : 'text-[#444748] hover:bg-[#e8e8e8]' }}">
                <span class="material-symbols-outlined">mail</span>
                <span class="text-[12px] font-semibold" style="letter-spacing: 0.05em;">Pesan Masuk</span>
            </a>
            <a href="{{ route('agent.users.index') }}" class="flex items-center gap-4 px-4 py-3 transition-all duration-200 ease-in-out rounded-lg {{ $isUsers ? 'bg-[#1c1b1b] text-white border-l-4 border-[#745b1b] rounded-r-lg' : 'text-[#444748] hover:bg-[#e8e8e8]' }}">
                <span class="material-symbols-outlined">manage_accounts</span>
                <span class="text-[12px] font-semibold" style="letter-spacing: 0.05em;">Kelola User</span>
            </a>
            @endif
        </nav>

        <div class="pt-6 px-1">
            <p class="text-[10px] text-[#444748]/60 font-medium">Prime Property</p>
        </div>
    </aside>

    <main class="ml-[280px] h-screen overflow-y-auto custom-scrollbar">
        <header class="sticky top-0 w-full z-40 bg-[#f9f9f9]/95 backdrop-blur-md border-b border-[#c4c7c7] h-20 flex items-center justify-between px-12">
            <div class="flex items-center gap-4">
                <h1 class="text-[18px] font-semibold text-[#1a1c1c]">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-1.5 px-2.5 py-1 bg-[#e8e8e8] rounded-lg text-[12px] font-semibold text-[#444748]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ auth()->user()->role }}
                </span>
                <form method="POST" action="{{ route('agent.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-[#1a1c1c] text-white px-4 py-2 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-opacity" style="letter-spacing: 0.05em;">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <div class="max-w-[1440px] mx-auto px-12 py-10 space-y-10">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-500 text-[20px]">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="w-full py-6 bg-[#f9f9f9] border-t border-[#c4c7c7]">
            <div class="flex flex-col md:flex-row justify-between items-center px-12 max-w-[1440px] mx-auto gap-6">
                <div class="flex items-center gap-4">
                    <span class="text-[18px] font-bold text-[#1a1c1c]">Prime Property</span>
                </div>
                <p class="text-[14px] text-[#444748]/60">&copy; {{ date('Y') }} Prime Property Enterprise. All rights reserved.</p>
            </div>
        </footer>
    </main>

    <script>
        document.querySelector('main')?.addEventListener('scroll', function() {
            this.querySelector('header').classList.toggle('shadow-sm', this.scrollTop > 20);
        });
    </script>

    @stack('scripts')
</body>
</html>
