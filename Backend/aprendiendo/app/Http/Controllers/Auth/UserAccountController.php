<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash as FacadesHash;

class UserAccountController extends Controller
{
    public function create()
    {
        return inertia('UserAccount/CreateUser');
    }

    public function store(Request $request)
    {
        // $user = User::make($request->validate([
        $user = User::create($request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]));

        // $user->password = FacadesHash::make($user->password);
        $user->save();
        Auth::login($user);

        event( new Registered($user));

        return redirect()->route('listings.index')
            ->with('success', 'User account created successfully.');
    }

}
