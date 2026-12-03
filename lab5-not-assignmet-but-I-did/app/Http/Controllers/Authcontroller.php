<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Authcontroller extends Controller
{
    public function showRegister(Request $request) {
        return view('auth.register');
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function register(Request $request) {
        $data = $request->validate([
            'name'=>['required', 'string', 'max:255'],
            'email'=>['required', 'email', 'max:255', 'unique:users,email'],
            'password'=>['required', 'string', 'min:8', 'confirmed']
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);

        $user->save();

        return redirect()->route('login')->with('success', 'Account created')->onlyInput('email');
    }

    public function login(Request $request) {
        $data = $request->validate([ 
            'email'=>['required', 'email'] ,
            'password'=>['required', 'string']
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email'=>'email or password is incorrect'])->onlyInput('email');
    
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'You have signed out.');
    }

}


// Auth::logout();
// $request->session()->invalidate();
// $request->session()->regenerateToken();
// return redirect()->route('login')->with('success', 'logout successfully')