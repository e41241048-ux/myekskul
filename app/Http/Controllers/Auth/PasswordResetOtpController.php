<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetOtpController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                function (string $attribute, string $value, \Closure $fail) {
                    if (Str::contains(Str::lower($value), '@gmail.com') && !Str::endsWith(Str::lower($value), '@gmail.com')) {
                        $fail('Alamat email tidak valid.');
                    }
                },
                'exists:users,email',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar.',
        ]);

        $otp = (string) random_int(100000, 999999);
        $now = Carbon::now();

        DB::table('password_reset_otps')->updateOrInsert(
            ['email' => $validated['email']],
            [
                'otp_hash' => Hash::make($otp),
                'expires_at' => $now->copy()->addMinutes(10),
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        Mail::send('emails.password-reset-otp', ['otp' => $otp], function ($message) use ($validated) {
            $message->to($validated['email'])->subject('Kode OTP Reset Password');
        });

        $request->session()->put('password_reset_email', $validated['email']);
        $request->session()->forget('password_reset_verified');

        return redirect()->route('password.otp.show')->with('status', 'Kode OTP telah dikirim ke email Anda.');
    }

    public function showOtpForm(Request $request)
    {
        if (!$request->session()->has('password_reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verifikasi.index');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => ['required', 'array', 'size:6'],
            'code.*' => ['required', 'digits:1'],
        ], [
            'code.required' => 'Kode OTP wajib diisi.',
            'code.array' => 'Format kode OTP tidak valid.',
            'code.size' => 'Kode OTP harus 6 digit.',
            'code.*.required' => 'Setiap kotak kode wajib diisi.',
            'code.*.digits' => 'Setiap kotak kode harus 1 digit.',
        ]);

        $email = $request->session()->get('password_reset_email');
        if (!$email) {
            return redirect()->route('password.request');
        }

        $record = DB::table('password_reset_otps')->where('email', $email)->first();
        if (!$record) {
            return back()->withErrors(['code' => 'Kode OTP tidak ditemukan. Silakan kirim ulang.']);
        }

        if (Carbon::now()->greaterThan(Carbon::parse($record->expires_at))) {
            return back()->withErrors(['code' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.']);
        }

        $inputOtp = implode('', $request->input('code'));
        if (!Hash::check($inputOtp, $record->otp_hash)) {
            return back()->withErrors(['code' => 'Kode OTP tidak valid.']);
        }

        $request->session()->put('password_reset_verified', true);

        return redirect()->route('password.otp.reset');
    }

    public function resend(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (!$email) {
            return redirect()->route('password.request');
        }

        $otp = (string) random_int(100000, 999999);
        $now = Carbon::now();

        DB::table('password_reset_otps')->updateOrInsert(
            ['email' => $email],
            [
                'otp_hash' => Hash::make($otp),
                'expires_at' => $now->copy()->addMinutes(10),
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        Mail::send('emails.password-reset-otp', ['otp' => $otp], function ($message) use ($email) {
            $message->to($email)->subject('Kode OTP Reset Password');
        });

        return back()->with('status', 'Kode OTP baru telah dikirim.');
    }

    public function showResetForm(Request $request)
    {
        if (!$request->session()->get('password_reset_verified')) {
            return redirect()->route('password.request');
        }

        return view('auth.lupa-password.reset-otp', [
            'email' => $request->session()->get('password_reset_email'),
        ]);
    }

    public function updatePassword(Request $request)
    {
        if (!$request->session()->get('password_reset_verified')) {
            return redirect()->route('password.request');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $email = $request->session()->get('password_reset_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.request');
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        DB::table('password_reset_otps')->where('email', $email)->delete();
        $request->session()->forget(['password_reset_email', 'password_reset_verified']);

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui.');
    }
}
