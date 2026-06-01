<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Agent — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-color: #1A1A1A;
            color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
        }
        .glass-overlay {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .auth-input {
            background-color: #1A1A1A;
            border: 1px solid rgba(116, 120, 120, 0.3);
            color: white;
        }
        .auth-input:focus {
            border-color: #C9A961;
            box-shadow: 0 0 0 1px #C9A961;
            outline: none;
        }
        .auth-input::placeholder {
            color: rgba(116, 120, 120, 0.5);
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #1A1A1A inset !important;
            -webkit-text-fill-color: white !important;
            caret-color: white;
        }
    </style>
</head>
<body class="font-sans overflow-hidden">
    <main class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Atmospheric Background -->
        <div class="absolute inset-0 z-0">
            <div class="absolute top-[-10%] left-[-5%] w-[40%] h-[40%] bg-[#C9A961] opacity-5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-5%] w-[40%] h-[40%] bg-[#C9A961] opacity-5 rounded-full blur-[120px]"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(circle at center, rgba(255,255,255,0.02) 1px, transparent 1px); background-size: 40px 40px;"></div>
        </div>

        <!-- Login Container -->
        <section class="relative z-10 w-full max-w-[440px] px-4 md:px-0">
            <div class="flex flex-col items-center mb-10">
                <div class="mb-6">
                    <img src="{{ asset('logo-prime.jpeg') }}" alt="Prime Property" class="h-16 w-auto mx-auto">
                </div>
                <div class="text-center">
                    <h1 class="text-[32px] font-semibold tracking-tight text-white mb-1">Agent Portal</h1>
                    <p class="text-[#c4c7c7] text-[14px] opacity-80">Secure access to premium enterprise assets.</p>
                </div>
            </div>

            <!-- Login Form Card -->
            <div class="glass-overlay rounded-lg p-10" style="box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
                @if ($errors->any())
                    <div class="mb-6 bg-[#ba1a1a]/10 border border-[#ba1a1a]/30 text-[#ffb3af] px-4 py-3 rounded-sm text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">error</span>
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('agent.login') }}" id="loginForm" class="space-y-6">
                    @csrf

                    <!-- Email Field -->
                    <div class="space-y-1">
                        <label class="block text-[12px] font-semibold tracking-[0.05em] text-[#c4c7c7] uppercase" for="email">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#c4c7c7] group-focus-within:text-[#C9A961] transition-colors">
                                <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="auth-input block w-full pl-[48px] pr-4 py-4 rounded-sm text-white transition-all duration-300" placeholder="agent@primeproperty.com" required autofocus>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-1">
                        <div class="flex justify-between items-center">
                            <label class="block text-[12px] font-semibold tracking-[0.05em] text-[#c4c7c7] uppercase" for="password">Password</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#c4c7c7] group-focus-within:text-[#C9A961] transition-colors">
                                <span class="material-symbols-outlined text-[20px]">lock</span>
                            </div>
                            <input type="password" id="password" name="password" class="auth-input block w-full pl-[48px] pr-4 py-4 rounded-sm text-white transition-all duration-300" placeholder="••••••••" required>
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#c4c7c7] hover:text-white transition-colors">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded-sm bg-[#1A1A1A] border-[rgba(116,120,120,0.3)] text-[#C9A961] focus:ring-[#C9A961] transition-all cursor-pointer">
                        <label class="text-[12px] font-semibold tracking-[0.05em] text-[#c4c7c7] cursor-pointer select-none" for="remember">Remember this device</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="loginButton" class="w-full bg-[#C9A961] hover:bg-[#B3934F] active:scale-[0.98] text-white text-[18px] font-semibold py-4 rounded-sm shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Login Securely</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>

                <!-- Footer Links -->
                <div class="mt-10 pt-6 border-t border-white/10 text-center">
                    <p class="text-[#c4c7c7] text-[12px] font-semibold tracking-[0.05em]">Unauthorized access is strictly prohibited.</p>
                    <div class="mt-2 flex justify-center gap-6">
                        <a href="{{ route('home') }}" class="text-[11px] text-[#C9A961] hover:underline font-medium">Back to Home</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Minimalist Footer -->
        <footer class="absolute bottom-6 w-full hidden md:block">
            <div class="max-w-[1440px] mx-auto px-[48px] flex justify-between items-center text-[#c4c7c7]/50 text-[11px] font-medium tracking-[0.02em]">
                <span>&copy; {{ date('Y') }} Prime Property Enterprise. All rights reserved.</span>
                <div class="flex gap-6 uppercase tracking-widest">
                    <a href="{{ route('home') }}" class="hover:text-[#C9A961] transition-colors">Home</a>
                    <a href="{{ route('contact') }}" class="hover:text-[#C9A961] transition-colors">Contact</a>
                </div>
            </div>
        </footer>
    </main>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword')?.addEventListener('click', function() {
            var input = document.getElementById('password');
            var icon = this.querySelector('.material-symbols-outlined');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        });

        // Submit button loading state
        document.getElementById('loginForm')?.addEventListener('submit', function() {
            var btn = document.getElementById('loginButton');
            btn.disabled = true;
            btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Authenticating...</span>';
        });

        // Micro-interaction: icon fill on focus
        document.querySelectorAll('input').forEach(function(input) {
            input.addEventListener('focus', function() {
                var icon = this.closest('.group')?.querySelector('.material-symbols-outlined');
                if (icon) icon.style.fontVariationSettings = "'FILL' 1";
            });
            input.addEventListener('blur', function() {
                var icon = this.closest('.group')?.querySelector('.material-symbols-outlined');
                if (icon) icon.style.fontVariationSettings = "'FILL' 0";
            });
        });
    </script>
</body>
</html>
