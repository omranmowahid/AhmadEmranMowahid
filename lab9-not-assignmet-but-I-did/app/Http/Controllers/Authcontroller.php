<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Authcontroller extends Controller
{
    public function login(Request $request) {
        $data = $request->validate([
            'email'=>['email', 'required'],
            'password'=>['string', 'min:8', ]
        ]);

        if(Auth::attempt($data)){
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email'=>'email or password is incorrect'])->onlyInput('email');
    }

    public function register(Request $request) {
        $data = $request->validate([
            'name'=>['string'],
            'email'=>['email', 'required', 'unique:users,email'],
            'password'=>['string', 'min:8', 'confirmed']
        ]);

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->route('login')->with('success', 'Account is created successfuly')->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'log out successfuly');
    }
}
