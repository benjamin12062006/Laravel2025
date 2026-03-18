<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(){
        // dd(Auth::user());
        // dd(Listing::all());
        // dd(Auth::user());

        // dd(
        //     Hash::make('password'),
        //     ''
        // )
        return inertia(
            'index/index',
            [
                'message'=> 'Bienvenido a la pagina principal',
            ]
        );
    }

    public  function  show()
    {
        return inertia('index/show');
    }
}
