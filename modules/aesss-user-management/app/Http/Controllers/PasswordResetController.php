<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * P001 – Forgot Password (US002 alternative flow 2).
 */
class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    /** Send a single-use password reset link to the registered email. */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email|max:150']);

        $user = User::where('ucaEmail', $request->input('email'))->first();
        $message = 'If this email is registered, a password reset link has been sent to it.';

        if (! $user) {
            return back()->with('success', $message);
        }

        $token = DB::transaction(function () use ($user) {
            $locked = User::whereKey($user->uacID)->lockForUpdate()->firstOrFail();
            return PasswordResetToken::generateToken($locked);
        });
        // Use the configured application URL so the request Host header cannot
        // change the destination embedded in the email.
        $link = rtrim(config('app.url'), '/') . route('password.reset', $token, false);

        try {
            Mail::to($user->ucaEmail)->send(new PasswordResetMail($link));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', $message);
    }

    public function showReset(string $token)
    {
        if (! PasswordResetToken::validateToken($token)) {
            return redirect()->route('password.forgot')
                ->with('error', 'This reset link is not valid. It may have expired or already been used. Please ask for a new one.');
        }

        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['password.confirmed' => 'The two passwords do not match.']);

        $reset = DB::transaction(function () use ($request) {
            $digest = hash('sha256', $request->input('token'));
            $owner = PasswordResetToken::where('token', $digest)->value('uacID');
            if (! $owner) {
                return false;
            }
            $user = User::whereKey($owner)->lockForUpdate()->first();
            $record = PasswordResetToken::where('token', $digest)->lockForUpdate()->first();
            if (! $user || ! $record || $record->isUsed || $record->isExpired()) {
                return false;
            }
            $user->ucaPassword = Hash::make($request->input('password'));
            $user->remember_token = Str::random(60);
            $user->save();
            PasswordResetToken::where('uacID', $user->uacID)->update(['isUsed' => true]);
            return true;
        });
        if (! $reset) {
            return redirect()->route('password.forgot')
                ->with('error', 'This reset link is not valid. It may have expired or already been used.');
        }

        return redirect()->route('login')->with('success', 'Your password has been reset. Please log in with your new password.');
    }
}
