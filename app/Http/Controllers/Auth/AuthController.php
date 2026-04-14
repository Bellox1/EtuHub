<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function handleLogin(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
        ]);

        $user = User::where('identifiant', '=', $request->identifier)
                    ->orWhere('email', '=', $request->identifier)
                    ->first();

        if (!$user) {
            return back()->withErrors(['identifier' => __('auth.auth_failed')]);
        }

        // Si l'utilisateur est déjà actif, on demande le mot de passe
        if ($user->is_active) {
            return view('auth.password', ['identifier' => $request->identifier]);
        }

        // Sinon, flux OTP
        $this->otpService->generate($request->identifier);

        return view('auth.otp', ['identifier' => $request->identifier]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'code' => 'required|array|size:6',
        ]);

        $code = implode('', $request->code);

        if ($this->otpService->verify($request->identifier, $code)) {
            // Stocker en session pour la définition du mot de passe
            session(['otp_verified_identifier' => $request->identifier]);
            return redirect()->route('auth.set-password');
        }

        return back()->withErrors(['code' => __('auth.otp_invalid')]);
    }

    public function loginWithPassword(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'password' => 'required',
        ]);

        $field = filter_var($request->identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'identifiant';

        if (Auth::attempt([$field => $request->identifier, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended($this->redirectPath());
        }

        return back()->withErrors(['password' => __('auth.password_incorrect')]);
    }

    public function showSetPassword()
    {
        if (!session('otp_verified_identifier')) {
            return redirect()->route('login');
        }

        return view('auth.set-password');
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $identifier = session('otp_verified_identifier');
        $user = User::where('identifiant', '=', $identifier)
                    ->orWhere('email', '=', $identifier)
                    ->first();

        if (!$user) {
            return redirect()->route('login');
        }

        $user->update([
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        Auth::login($user);
        session()->forget('otp_verified_identifier');

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    protected function redirectPath()
    {
        return Auth::user()->role === 'admin' ? route('admin.dashboard') : route('student.dashboard');
    }
}
