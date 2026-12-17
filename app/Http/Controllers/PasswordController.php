<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class PasswordController extends Controller
{
    public function forgotPasswordForm()
    {

        return view('auth.forgot-password');
    }

    public function send(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);

        try {
            Password::sendResetLink($data);
        } catch (TransportExceptionInterface $e) {
            logger()->warning('Password reset email delivery failed.');
        }

        return back()->with('status',
            'If the account exists, check your inbox for a reset link.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset($data, function (User $user, $password) {
            $user->password = Hash::make($password);
            $user->setRememberToken(Str::random(60));
            $user->save();
        });

        if ($status === Password::PasswordReset) {
            return redirect('/login')->with('status', __($status));
        }

        return back()->withErrors(['email' => 'Request a fresh link.']);
    }
}
