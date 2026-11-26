<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class adminController extends Controller
{
    public function admin(){

        $user=User::findOrFail(1);
        $user->makeAdmin();
        return 'user is now admin';

    }
}
