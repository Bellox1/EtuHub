<?php

namespace App\Services;

use App\Models\Otp;
use App\Models\User;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class OtpService
{
    /**
     * Génère un code OTP pour un identifiant donné.
     */
    public function generate(string $identifier): Otp
    {
        // Supprimer les anciens codes non utilisés
        Otp::where('identifier', '=', $identifier)->where('used', '=', false)->delete();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $otp = Otp::create([
            'identifier' => $identifier,
            'token' => $code,
            'used' => false,
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Envoyer l'email
        $this->sendEmail($identifier, $code);

        return $otp;
    }

    /**
     * Vérifie la validité d'un code OTP.
     */
    public function verify(string $identifier, string $token): bool
    {
        $otp = Otp::where('identifier', '=', $identifier)
            ->where('token', '=', $token)
            ->where('used', '=', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if ($otp) {
            $otp->update(['used' => true]);
            return true;
        }

        return false;
    }

    /**
     * Envoie l'email OTP.
     */
    protected function sendEmail(string $identifier, string $code)
    {
        $email = $identifier;

        if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('identifiant', '=', $identifier)->first();
            if ($user) {
                $email = $user->email;
            }
        }

        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($email)->send(new OtpMail($code));
        }
    }
}
