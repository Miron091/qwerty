<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth');
//    }

    public function dashboard()
    {
        $user = Auth::user();
//        $roleRequests = $user->requests()->latest();
        $roleRequests = $user->requests();
        return View::make('user.dashboard', [
            'user' => $user,
            'roleRequests' => $roleRequests
        ]);
    }
}
