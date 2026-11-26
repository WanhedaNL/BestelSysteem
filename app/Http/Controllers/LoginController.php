<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
public function login(Request $request)


{
    $validated=$request->validate(
        [
            'email'=>['required','email'],
            'password' => ['required', 'string'],

        ]
        );


    if(Auth::attempt($validated)){
        $request->session()->regenerate();
        return redirect()->route('home');
    }
    return back()->withErrors([
        'email'=>'E-mail of wachtwoord is onjuist.'

    ]);




}
}
