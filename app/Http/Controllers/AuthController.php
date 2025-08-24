<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        if(Auth::check()){
            return redirect(route('homepage'));
        }
        return view('login');
    }

    public function loginPost(Request $request){
        $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);
    
        $credentials = $request->only("email", "password");
    
        if(Auth::attempt($credentials)){
            return redirect()->intended(route("homepage"));
        }
    
        return redirect(route("login"))->with("error", "Login failed. Invalid credentials.");
    }    
    

    public function Signup(){
        if(Auth::check()){
            return redirect(route('homepage'));
        }
        return view('Signup');
    }

    public function SignupPost(Request $request){
        $request->validate([
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6|confirmed",
            "terms" => "accepted"
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        if($user->save()){
            return redirect(route("login"))->with("success", "User Created Successfully");
        }
        return redirect(route("Signup"))->with("error", "User Failed To Register");
    }
}
