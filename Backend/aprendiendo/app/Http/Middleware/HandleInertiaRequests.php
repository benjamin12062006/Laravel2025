<?php

namespace App\Http\Middleware;

use Auth;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array // lo que se comparte en todas la vistas
    {
        Auth::user(); // Asegura que el usuario esté autenticado porque lo que hace es que se cargue el usuario en la sesión
        return array_merge(parent::share($request),[
            'flash' => [
                'success' => $request->session()->get('success'),
            ],
            'user' => $request->user() ? [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'notificationCount'=> $request->user()->unreadNotifications->count()
            ] : null,
        ]);
    }
}
