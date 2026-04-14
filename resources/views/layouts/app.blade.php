<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title') | {{ __('common.app_name') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    @php
        $etab = auth()->user()->etablissement;
        $primary = $etab->couleur_primaire ?? '#6366f1'; // Indigo par défaut pour SuperAdmin
        $secondary = $etab->couleur_secondaire ?? '#4f46e5';
        $tertiary = $etab->couleur_tertiaire ?? '#4338ca';
    @endphp

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "{{ $primary }}",
                        "secondary": "{{ $secondary }}",
                        "tertiary": "{{ $tertiary }}",
                        "surface": "#f8f9fc",
                        "surface-variant": "#ffffff",
                        "on-surface": "#1a1c2e",
                        "on-surface-variant": "#64748b",
                    },
                    borderRadius: {
                        "lg": "0.5rem",
                        "xl": "1rem",
                        "full": "9999px"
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .active-link { background: {{ $primary }}15; color: {{ $primary }}; }
        .active-link .material-symbols-outlined { font-variation-settings: 'FILL' 1; }
    </style>
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-72 bg-white border-r border-slate-100 flex flex-col z-20 transition-all duration-300">
            <div class="p-6 flex items-center gap-3">
                @if($etab && $etab->logo)
                    <img src="{{ asset('storage/' . $etab->logo) }}" class="h-10 w-auto object-contain" alt="Logo">
                @else
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-2xl" style="font-variation-settings: 'FILL' 1;">{{ $etab ? 'school' : 'settings_suggest' }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="font-headline text-lg font-extrabold text-primary tracking-tighter leading-none">{{ $etab->nom ?? 'ValidEtu Admin' }}</h1>
                    <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">{{ $etab ? 'ValidEtu Core' : __('common.global_control') }}</span>
                </div>
            </div>

            <nav class="flex-grow px-4 space-y-1.5 mt-4 overflow-y-auto no-scrollbar">
                @if(auth()->user()->role === 'superadmin')
                    <p class="px-4 py-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('common.master_admin') }}</p>
                    <a href="{{ route('superadmin.etablissements.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('superadmin.*') ? 'active-link' : 'text-slate-500 hover:bg-slate-50' }}">
                        <span class="material-symbols-outlined">apartment</span>
                        <span class="font-semibold text-sm">{{ __('common.institutions') }}</span>
                    </a>
                @elseif(auth()->user()->role === 'admin')
                    <p class="px-4 py-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.system_admin') }}</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'active-link' : 'text-slate-500 hover:bg-slate-50' }}">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span class="font-semibold text-sm">{{ __('common.dashboard') }}</span>
                    </a>
                @else
                    <p class="px-4 py-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('common.academic_suite') }}</p>
                    <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('student.dashboard') ? 'active-link' : 'text-slate-500 hover:bg-slate-50' }}">
                        <span class="material-symbols-outlined">analytics</span>
                        <span class="font-semibold text-sm">{{ __('common.dashboard') }}</span>
                    </a>
                @endif

                <p class="px-4 py-2 mt-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('common.collaboration') }}</p>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:bg-slate-50 transition-all duration-200">
                    <span class="material-symbols-outlined">forum</span>
                    <span class="font-semibold text-sm">{{ __('chat.community_hub') }}</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:bg-slate-50 transition-all duration-200">
                    <span class="material-symbols-outlined">groups</span>
                    <span class="font-semibold text-sm">{{ __('chat.clubs') }}</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100">
                <div class="bg-slate-50 rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="flex-grow overflow-hidden">
                        <p class="text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-400 font-semibold truncate">{{ auth()->user()->role }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="material-symbols-outlined text-slate-300 hover:text-red-500 transition-colors">logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-grow flex flex-col min-w-0 bg-surface">
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-100 flex items-center justify-between px-8 z-10 sticky top-0">
                <h2 class="font-headline text-xl font-bold tracking-tight">@yield('title')</h2>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-full border border-slate-100">
                        <span class="material-symbols-outlined text-sm text-slate-400">language</span>
                        <select onchange="window.location.href='/lang/'+this.value" class="bg-transparent border-none text-[10px] font-bold uppercase tracking-widest focus:ring-0 cursor-pointer">
                            <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>FR</option>
                            <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>EN</option>
                        </select>
                    </div>
                    <button class="w-10 h-10 rounded-full bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-primary transition-colors relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                </div>
            </header>

            <div class="flex-grow overflow-y-auto p-8">
                @if(session('success'))
                    <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-xl flex items-center gap-3 text-green-700">
                        <span class="material-symbols-outlined">check_circle</span>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
