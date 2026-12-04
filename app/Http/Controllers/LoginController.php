<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // The designated response types necessitated by the different output types
    public function authenticate(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
 
            // This necessitates RedirectResponse or else it will not be understood
            // return redirect()->route('users.home');

            return response()->json(['works']);

        } else {
            // This necessitates JsonResponse or else it will not be understood
            return response()->json([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }
    }
}
