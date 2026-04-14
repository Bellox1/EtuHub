@extends('layouts.auth')

@section('title', __('auth.login_title'))

@section('content')
<div class="flex flex-col flex-grow justify-center">
    <div class="mb-8">
        <h2 class="font-headline text-3xl font-bold text-slate-900 tracking-tight mb-2">{{ __('auth.welcome_back') }}</h2>
        <p class="text-slate-500 text-sm">{{ __('auth.login_instruction') }}</p>
    </div>

    <form action="{{ route('login.handle') }}" method="POST" class="space-y-6">
        @csrf
        <div class="space-y-2">
            <label class="font-label text-xs font-semibold text-slate-400 tracking-wider uppercase" for="identifier">{{ __('common.identifiant') }}</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">badge</span>
                <input name="identifier" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all duration-200 outline-none text-slate-900 placeholder:text-slate-300" id="identifier" placeholder="{{ __('auth.identifiant_placeholder') }}" type="text" required/>
            </div>
            @error('identifier')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-container text-white font-headline font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all duration-300 flex items-center justify-center gap-2">
            {{ __('auth.request_otp') }}
            <span class="material-symbols-outlined text-lg">arrow_forward</span>
        </button>
    </form>
</div>
@endsection
