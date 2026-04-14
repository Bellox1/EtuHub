@extends('layouts.auth')

@section('title', __('auth.first_login_title'))

@section('content')
<div class="flex flex-col flex-grow justify-center">
    <div class="mb-8">
        <h2 class="font-headline text-3xl font-bold text-slate-900 tracking-tight mb-2">{{ __('auth.first_login_title') }}</h2>
        <p class="text-slate-500 text-sm">{{ __('auth.first_login_instruction') }}</p>
    </div>

    <form action="{{ route('auth.set-password.submit') }}" method="POST" class="space-y-6">
        @csrf
        <div class="space-y-4">
            <div class="space-y-2">
                <label class="font-label text-xs font-semibold text-slate-400 tracking-wider uppercase" for="password">{{ __('auth.password') }}</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                    <input name="password" type="password" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none" required/>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-label text-xs font-semibold text-slate-400 tracking-wider uppercase" for="password_confirmation">{{ __('auth.password_confirmation') }}</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                    <input name="password_confirmation" type="password" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none" required/>
                </div>
            </div>
        </div>
        @if($errors->any())
            <p class="text-red-500 text-xs mt-2 text-center">{{ $errors->first() }}</p>
        @endif

        <button type="submit" class="w-full bg-primary hover:bg-primary-container text-white font-headline font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all duration-300">
            {{ __('auth.set_password_submit') }}
        </button>
    </form>
</div>
@endsection
