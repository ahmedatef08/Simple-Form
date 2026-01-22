<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SignupController extends Controller
{
    public function create(){
        return view("auth.signup");
    }


    public function store(Request $request){
        $request->validate([
            "name"=>["required"],
            "email"=> "required|email|unique:users,email",
            "password"=> "required|min:8",
        ]);

        $user = User::create([
            "name"=> $request->name,
            "email"=> $request->email,
            "password"=> Hash::make($request->password),
        ]);
        Auth::login($user);
        return redirect("/ideas");
    }

}
