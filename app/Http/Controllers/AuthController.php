<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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

    public function login() {


    }

}
