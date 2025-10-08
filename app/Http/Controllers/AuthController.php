<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class AuthController extends Controller
{
    //

    public function attempt(Request $request){

        $validator = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $credentials['type'] = ['super_admin', 'admin'];

        if (Auth::attempt($credentials)) {
            $currentUser = Auth::user();
            return redirect()->intended('/admin/dashboard');                
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('error', 'Email ou mot de passe incorrects!');

    }

    public function login(){
        if(Auth::check()){
            return redirect("admin/dashboard");
        }
        return view("auth.login");
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("admin/login");
    }
}
