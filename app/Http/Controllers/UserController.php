<?php

namespace App\Http\Controllers;

use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function login(){
        return view('user.login');
    }
    public function logincheck(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6'
        ]);
        if(Auth::attempt($request->only('email','password'))){
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }
        // throw ValidationException::withMessage
        
    }
public function Logout(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
}
}
