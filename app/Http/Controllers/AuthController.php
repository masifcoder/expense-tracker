<?php

namespace App\Http\Controllers;

use App\Mail\AdminNotifyMail;
use App\Mail\OtpMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AuthController extends Controller
{
    // show register form
    public function register_form()
    {

        return view('auth.register');
    }

    // show loign form
    public function login_form()
    {

        return view('auth.login');
    }

    // register a user
    public function register(Request $request)
    {

        $data = $request->validate([
            'name' => ['required', 'min:3', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required',  'confirmed',
                // Password::min(8)
                // ->letters()
                // ->mixedCase()
                // ->numbers()
                // ->symbols()
                // ->uncompromised()
            ],
        ]);

        // dd($data);

        // register user and redirect to login form
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $request->session()->put('pending_id', $user->id);

        // new user registration email
        Mail::to("masifmirza927@gmail.com")->send(new AdminNotifyMail($user->name, $user->email, $user->created_at));

        return $this->sendCode($user);

        // return redirect()->route('show_login_form')->with('success', 'User reugistered successfully');

    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        if (Auth::attempt($data + [
            fn ($query) => $query->whereNotNull('email_verified_at'),
        ])) {
            $request->session()->forget('pending_id');
            $request->session()->regenerate();

            return redirect('/dashboard');
        }

        $pending = User::where('email', $data['email'])
            ->whereNull('email_verified_at')->first();

        if ($pending && Auth::validate($data + ['id' => $pending->id])) {
            $request->session()->put('pending_id', $pending->id);

            return redirect('/verify-otp')->with(
                'status', 'Enter your latest code or request a new one.'
            );
        }

        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('show_login_form');
    }

    private function sendCode(User $user)
    {
        $code = (string) random_int(100000, 999999);
        $user->otp_hash = Hash::make($code);
        $user->otp_expires_at = now()->addMinutes(10);
        $user->otp_attempts = 0;
        $user->save();

        try {
            Mail::to($user)->send(new OtpMail($user->name, $code));
            $status = 'Check your inbox for a six-digit code.';
        } catch (TransportExceptionInterface $e) {
            $status = 'Mail failed. Please try Resend code later.';
        }

        return redirect('/verify-otp')->with('status', $status);
    }

    public function verify(Request $request)
    {
        $data = $request->validate(['otp' => 'required|string|digits:6']);
        $id = $request->session()->get('pending_id');

        $verified = DB::transaction(function () use ($id, $data) {
            $user = User::whereKey($id)->lockForUpdate()->first();
            if (! $user || $user->email_verified_at || ! $user->otp_hash
                || ! $user->otp_expires_at || $user->otp_expires_at->isPast()
                || $user->otp_attempts >= 5) {
                return null;
            }

            if (! Hash::check($data['otp'], $user->otp_hash)) {
                $user->increment('otp_attempts');

                return null;
            }

            $user->email_verified_at = now();
            $user->otp_hash = null;
            $user->otp_expires_at = null;
            $user->otp_attempts = 0;
            $user->save();

            return $user;
        });

        if (! $verified) {
            return back()->withErrors([
                'otp' => 'Check the code or request a new one.',
            ]);
        }
        $request->session()->forget('pending_id');
        try {
            Mail::to($verified)->send(new WelcomeMail($verified->name));
        } catch (TransportExceptionInterface $e) {
            logger()->warning('Welcome email delivery failed.');
        }

        return redirect('/login')->with('status', 'Verified. Sign in.');
    }

    public function resend(Request $request)
    {
        $id = $request->session()->get('pending_id');
        $user = User::whereNull('email_verified_at')->find($id);

        return $user ? $this->sendCode($user) : redirect('/login');
    }
}
