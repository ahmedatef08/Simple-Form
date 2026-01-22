<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function create(){
        return view("auth.login");
    }

    public function store(Request $request){
        $attributes=$request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(Auth::attempt($attributes)){
            session()->regenerate();
            return redirect('/ideas');
        }
        
        return back()->withErrors(['email'=>'Invalid credentials'])->onlyInput('email');
    }

    public function destroy(){
        Auth::logout();
        return redirect("/ideas");
    }
}
