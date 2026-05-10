<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        // TODO: Implement Google OAuth redirect
        return redirect()->route('login');
    }

    public function callback()
    {
        // TODO: Implement Google OAuth callback
        return redirect()->route('dashboard');
    }
}
