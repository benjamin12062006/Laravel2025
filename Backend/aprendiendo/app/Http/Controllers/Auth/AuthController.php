<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Auth;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException as ValidationValidationException;

class AuthController extends Controller
{
    public function create(){
        return inertia('Auth/Login');        
    }
    public function store(Request $request){
        if (!Auth::attempt($request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]),true)){
            throw ValidationValidationException::withMessages([
                'email' => 'Authentication failed',

            ]);
        }
        $request->session()->regenerate();// Regenera la sesión para prevenir ataques de fijación de sesión
        return inertia()->location('listings');
    }
    public function destroy(Request $request){
        Auth::logout();
        $request->session()->invalidate(); // Invalida la sesión actual
        $request->session()->regenerateToken(); // Regenera el token CSRF para prevenir
        return redirect()->route('listings.index');
    }
}
