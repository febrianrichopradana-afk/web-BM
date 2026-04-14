<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request){
        $request->validate([
        'email' => 'required|email|max:255',
        'password' => 'required|min:2|max:32',
        ]);
        if (Auth::attempt($request->only('email', 'password'), $request->remember)){
            if(Auth::user()->role == 'pengguna') return redirect('/pengguna');
            return redirect('/home');
        }
        return back()->with('failed', 'Email atau password salah');
    }

    public function regis(Request $request){
        $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|min:2|max:32',
        'confirm_password' => 'required|min:2|max:32|same:password',
        ]);

        $request['status'] = "verify";
        $user = User::create($request->all());
        Auth::login($user);
         return redirect('/pengguna');
    }


    public function logout(){
        Auth::logout(Auth::user());
        return redirect('/login');
    }
}
