<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title') | {{ __('common.app_name') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#00355f",
                        "secondary": "#2d4add",
                        "tertiary": "#003b32",
                        "surface": "#f9f9fe",
                        "on-surface": "#191c1f",
                        "primary-container": "#0f4c81",
                        "on-primary-container": "#8ebdf9",
                    },
                    borderRadius: {
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-panel { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); }
    </style>
</head>
<body class="bg-surface font-body text-on-surface flex min-h-screen items-center justify-center p-4">
    <main class="w-full max-w-5xl h-[700px] flex overflow-hidden rounded-xl shadow-[0_30px_60px_-12px_rgba(0,53,95,0.12)] bg-white">
        <!-- Left Side: Narrative Illustration -->
        <section class="hidden lg:flex lg:w-1/2 relative bg-primary items-center justify-center overflow-hidden">
            <div class="absolute inset-0 opacity-20 mix-blend-overlay">
                <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBiEYDzY3tN9yiOJJEJEhcW9VGiKP8R1f3B2DoTCsi4rD2Qxk2yWZeJluobP9UIFadnGpEaRdKFtAFLWogx9f891bP4L37R3G6YwULC5sg6ypjyYIaToXSh-l7ESaelDuRpjpjnmFz3jPTUxUpKJ2SxyCqdq4xsSxZQWMruPRM9BvveYNmUHpkAPw_YecQ_ikyFJBlUDQfruWDFBxIzwIZwkTQFcMcruX5Gtp6-8boE44URWuKE2BuqMhYC02GuDoVFvUKrgMJDs7HW"/>
            </div>
            <div class="relative z-10 p-12 flex flex-col items-start justify-end h-full w-full">
                <div class="bg-primary-container/30 backdrop-blur-md p-8 rounded-xl border border-white/10">
                    <h2 class="font-headline text-4xl font-extrabold text-white tracking-tighter mb-4">Empowering Scholarly Excellence.</h2>
                    <p class="text-white/80 text-lg leading-relaxed max-w-md">
                        Access your predictive academic trajectory and personalized insights through the secure gateway.
                    </p>
                </div>
            </div>
        </section>

        <!-- Right Side: Content -->
        <section class="w-full lg:w-1/2 flex flex-col p-8 md:p-16 relative">
            <header class="flex items-center gap-3 mb-12">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-2xl" style="font-variation-settings: 'FILL' 1;">school</span>
                </div>
                <div>
                    <h1 class="font-headline text-xl font-extrabold text-primary tracking-tighter leading-none">{{ __('common.app_name') }}</h1>
                    <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Academic Portal</span>
                </div>
            </header>

            @yield('content')

            <footer class="mt-auto pt-8 border-t border-slate-100 flex items-center justify-between opacity-60">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">lock</span>
                    <span class="text-[10px] font-semibold uppercase tracking-tighter">Encrypted Connection</span>
                </div>
                <div class="text-[10px] font-semibold uppercase tracking-tighter">
                    © {{ date('Y') }} {{ __('common.app_name') }}
                </div>
            </footer>
        </section>
    </main>
</body>
</html>
