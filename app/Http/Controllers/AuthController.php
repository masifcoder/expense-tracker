<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use League\CommonMark\Extension\SmartPunct\ReplaceUnpairedQuotesListener;

class AuthController extends Controller
{
    
    // show register form
    public function register_form() {
        
        return view("auth.register");
    }

    // show loign form
    public function login_form() {

        return view("auth.login");
    }

    // register a user
    public function register(Request $request) {

        
        $data = $request->validate([
            'name' => ['required', "min:3", "string", "max:255"],
            'email' => ['required', "email", "unique:users,email"],
            'password' => ['required',  'confirmed', 
        // Password::min(8)
        // ->letters()       
        // ->mixedCase()     
        // ->numbers()       
        // ->symbols()       
        // ->uncompromised()
        ]
        ]);

       // dd($data);

        // register user and redirect to login form
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        return redirect()->route("show_login_form")->with("success", "User reugistered successfully");

    }

    public function login(Request $request) {

        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        // login attemp
        if( !Auth::attempt($data) ) {
            return back()->withErrors(['email' => 'Email or password is wrong.']);
        } 

        // if login is successfull
        $request->session()->regenerate();
        return redirect()->route("dashboard.index");

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('show_login_form');
    }


}
