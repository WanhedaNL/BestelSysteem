<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function save(Request $request)
    {
        $validated=$request->validate([
            'name'=>['required','string','max:20'],
            'email'=>['required','email','unique:users,email'],
            'password'=>['required','confirmed','min:8']
        ]);
        $userr=User::create($validated);
 
        if($userr->exists){
            Auth::login($userr);
            $request->session()->regenerate();
            
            return redirect('/home')->with('success','success');

        }


    }
        
}
