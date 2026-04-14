@extends('layouts.auth')

@section('title', __('auth.otp_title'))

@section('content')
<div class="flex flex-col flex-grow justify-center">
    <div class="mb-8">
        <a href="{{ route('login') }}" class="mb-6 flex items-center gap-2 text-primary font-bold text-sm hover:translate-x-[-4px] transition-transform">
            <span class="material-symbols-outlined">arrow_back</span>
            {{ __('common.back') }}
        </a>
        <h2 class="font-headline text-3xl font-bold text-slate-900 tracking-tight mb-2">{{ __('auth.otp_title') }}</h2>
        <p class="text-slate-500 text-sm">{{ __('auth.otp_instruction', ['contact' => $identifier]) }}</p>
    </div>

    <form action="{{ route('login.otp.verify') }}" method="POST" class="space-y-8">
        @csrf
        <input type="hidden" name="identifier" value="{{ $identifier }}">
        <div class="flex justify-between gap-2 md:gap-3">
            @for ($i = 0; $i < 6; $i++)
                <input name="code[]" class="otp-input w-full h-14 md:h-16 text-center text-2xl font-headline font-bold bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none" maxlength="1" type="text" required/>
            @endfor
        </div>
        @error('code')
            <p class="text-red-500 text-xs mt-1 text-center">{{ $message }}</p>
        @enderror

        <div class="flex flex-col items-center gap-4">
            <button type="submit" class="w-full bg-primary hover:bg-primary-container text-white font-headline font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all duration-300">
                {{ __('auth.verify_otp') }}
            </button>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-slate-500">{{ __('auth.otp_not_received') }}</span>
                <a class="text-secondary font-bold hover:underline" href="#">{{ __('auth.resend_otp') }}</a>
            </div>
        </div>
    </form>
</div>

<script>
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
</script>
@endsection
