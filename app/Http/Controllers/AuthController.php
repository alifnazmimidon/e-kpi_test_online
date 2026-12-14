<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // =========================================================================
    // AUTHENTICATION (LOGIN & LOGOUT)
    // =========================================================================
    public function login(Request $request)
    {
        $request->validate([
            'worker_id' => 'required',
            'password'  => 'required',
        ]);

        $user = User::where('worker_id', $request->worker_id)->first();

        if ($user && Hash::check($request->password, $user->password_hash)) {
            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'HR') {
                return redirect()->route('hr.dashboard');
            } elseif ($user->role === 'LEADER') {
                return redirect()->route('leader.dashboard');
            } else {
                return redirect()->route('staff.profile');
            }
        }

        return back()->with('error', 'Invalid Worker ID or Password!')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // =========================================================================
    // FORGOT PASSWORD & RESET PASSWORD (EMAIL + 6-DIGIT OTP)
    // =========================================================================
    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return $email;
        }

        [$name, $domain] = explode('@', $email, 2);
        $visible = substr($name, 0, min(2, strlen($name)));

        return $visible . str_repeat('*', max(3, strlen($name) - 2)) . '@' . $domain;
    }

    private function sendOtpEmail(User $user, string $otp): void
    {
        $body = "Hello {$user->full_name},\n\n"
              . "Your One-Time Password (OTP) to reset your E-KPI System password is:\n\n"
              . "OTP CODE: {$otp}\n\n"
              . "This code is valid for 5 minutes. If you did not request a password reset, please ignore this email.\n\n"
              . "Regards,\n"
              . "Infinite Loop Media - E-KPI System";

        Mail::raw($body, function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('E-KPI System - Password Reset OTP Code');
        });
    }

    public function showForgotPassword()
    {
        return view('auth-forgot_password');
    }

    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->input('email')));
        $user  = User::whereRaw('LOWER(TRIM(email)) = ?', [$email])->first();

        if (!$user) {
            return back()
                ->with('error', 'Email address not found in the system!')
                ->withInput();
        }

        $otp = (string) random_int(100000, 999999);

        try {
            $this->sendOtpEmail($user, $otp);
        } catch (\Throwable $e) {
            Log::error('OTP Mail Error: ' . $e->getMessage());

            return back()
                ->with('error', 'Unable to send OTP email right now. Please check mail settings or try again.')
                ->withInput();
        }

        $request->session()->put('password_reset_otp', [
            'worker_id'  => $user->worker_id,
            'email'      => $user->email,
            'otp_hash'   => Hash::make($otp),
            'expires_at' => now()->addMinutes(5)->timestamp,
            'attempts'   => 0,
        ]);

        return redirect()
            ->route('password.reset')
            ->with('success', 'A 6-digit OTP code has been sent to ' . $this->maskEmail($user->email) . '.');
    }

    public function resendForgotOtp(Request $request)
    {
        $otpData = $request->session()->get('password_reset_otp');

        if (!$otpData || empty($otpData['worker_id'])) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Session expired. Please enter your email again.');
        }

        $user = User::where('worker_id', $otpData['worker_id'])->first();

        if (!$user) {
            $request->session()->forget('password_reset_otp');
            return redirect()
                ->route('password.request')
                ->with('error', 'Account not found.');
        }

        $otp = (string) random_int(100000, 999999);

        try {
            $this->sendOtpEmail($user, $otp);
        } catch (\Throwable $e) {
            Log::error('OTP Resend Error: ' . $e->getMessage());

            return back()->with('error', 'Failed to resend OTP email. Please try again.');
        }

        $request->session()->put('password_reset_otp', [
            'worker_id'  => $user->worker_id,
            'email'      => $user->email,
            'otp_hash'   => Hash::make($otp),
            'expires_at' => now()->addMinutes(5)->timestamp,
            'attempts'   => 0,
        ]);

        return back()->with('success', 'A new 6-digit OTP code has been sent to ' . $this->maskEmail($user->email) . '.');
    }

    public function showResetPassword(Request $request)
    {
        $otpData = $request->session()->get('password_reset_otp');

        if (!$otpData || empty($otpData['worker_id'])) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Please enter your email to request an OTP first.');
        }

        $user = User::where('worker_id', $otpData['worker_id'])->first();

        if (!$user) {
            $request->session()->forget('password_reset_otp');
            return redirect()
                ->route('password.request')
                ->with('error', 'Account not found.');
        }

        $maskedEmail = $this->maskEmail($user->email);

        return view('auth-reset_password', compact('user', 'maskedEmail'));
    }

    public function updateResetPassword(Request $request)
    {
        $otpData = $request->session()->get('password_reset_otp');

        if (!$otpData || empty($otpData['worker_id'])) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Session expired. Please verify your email again.');
        }

        $request->validate([
            'otp'              => 'required|digits:6',
            'new_password'     => 'required|string|min:8',
            'confirm_password' => 'required|same:new_password',
        ], [
            'otp.required'          => 'Please enter the 6-digit OTP sent to your email.',
            'otp.digits'            => 'OTP code must be exactly 6 digits.',
            'new_password.min'      => 'Password must contain at least 8 characters.',
            'confirm_password.same' => 'Passwords do not match.',
        ]);

        if (now()->timestamp > ($otpData['expires_at'] ?? 0)) {
            return back()->withErrors(['otp' => 'Your OTP code has expired. Please click Resend OTP.']);
        }

        $attempts = (int) ($otpData['attempts'] ?? 0);
        if ($attempts >= 5) {
            $request->session()->forget('password_reset_otp');
            return redirect()
                ->route('password.request')
                ->with('error', 'Too many invalid OTP attempts. Please request a new OTP.');
        }

        if (!Hash::check(trim($request->input('otp')), $otpData['otp_hash'])) {
            $otpData['attempts'] = $attempts + 1;
            $request->session()->put('password_reset_otp', $otpData);

            return back()->withErrors(['otp' => 'Invalid OTP code. Please check your email and try again.']);
        }

        User::where('worker_id', $otpData['worker_id'])->update([
            'password_hash' => Hash::make($request->input('new_password')),
        ]);

        $request->session()->forget('password_reset_otp');

        return redirect()
            ->route('login')
            ->with('success', 'Password reset successful. You can now log in.');
    }
}