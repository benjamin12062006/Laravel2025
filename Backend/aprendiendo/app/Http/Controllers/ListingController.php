<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Auth;
use Bus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Listing::class, 'listing'); // Autoriza automáticamente las acciones CRUD basadas en la política ListingPolicy.
    }

    /*
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
        // El constructor asegura que las acciones de crear, almacenar, actualizar y eliminar solo estén disponibles para usuarios autenticados.
        // Las acciones de indexar y mostrar son accesibles para todos los usuarios.
    }
    */
    /**
     * Display the specified resource.
     */
    public function show(Listing $listing) // 
    /*
         show(Listing $listing): Laravel recibe automáticamente el modelo Listing según el ID de la ruta (route model binding). No necesitas buscarlo manualmente.
        ['listing' => $listing]: Envía el modelo Listing ya resuelto a la vista Inertia para mostrar sus datos.
    */
    {
       
        /*
            if (!Auth::check()) return redirect()->route('login')->with('error');

            if (Auth::user()->cannot('view', $listing)) abort(403, 'Unauthorized action.');
            
            can: lo que hace es verificar si el usuario autenticado tiene permiso para ver el listado.
            cannot: Si el usuario no tiene permiso, se lanza una excepción 403 (Forbidden) con un mensaje de error.
            cual se deberia usar?: Se deberia usar cannot en lugar de can, ya que la lógica de autorización se basa en negar el acceso si el usuario no tiene permiso para ver el listado.
        */
        // $this->authorize('view', $listing);
            // Autoriza la acción de ver el listado utilizando la política ListingPolicy.
            // Si el usuario no está autorizado, se lanzará automáticamente una excepción 403 (Forbidden).
        $listing->load('images'); // Carga las imágenes asociadas al listado.
        $offer = !Auth::user() ? null : $listing->offers()->byMe()->first(); // Obtiene la oferta del usuario autenticado, si existe.
        return inertia(
            'Listing/Show',
            [
                'listing' => $listing,
                'offerMade' => $offer
            ]
        );
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'priceFrom', 
            'priceTo', 
            'beds', 
            'baths', 
            'areaFrom', 
            'areaTo', 
        ]);
       $filters= $filters ?? []; 
       $query = Listing::mostRecent()
            ->filter($filters)
            ->withoutSold()
            ->paginate(10)
            ->withQueryString();
        /*

            if ($filters['priceFrom'] ?? false){
                $query->where('price', '>=', $filters['priceFrom']); // Filtra los listados con precio mayor o igual a precio Desde
            }
            if ($filters['priceTo'] ?? false){
                $query->where('price', '<=', $filters['priceTo']); // Filtra los listados con precio menor o igual a precio Hasta
            }
            if ($filters['beds'] ?? false){
                $query->where('beds', '=', $filters['beds']); // Filtra los listados con el número exacto de camas
            }
            if ($filters['baths'] ?? false){
                $query->where('baths', '=', $filters['baths']); // Filtra los listados con el número exacto de baños
            }
            if ($filters['areaFrom'] ?? false){
                $query->where('area', '>=', $filters['areaFrom']); // Filtra los listados con área mayor o igual a área Desde
            }
                if ($filters['areaTo'] ?? false){   
                    $query->where('area', '<=', $filters['areaTo']); // Filtra los listados con área menor o igual a área Hasta
                }   
        */
        return inertia(
            'Listing/Index',
            [
                // 'listings' => Listing::all(),
                'filters'=> $filters,
                'listings' => $query
                    
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */



    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Listing $listing)
    {
        $listing->delete();

        return redirect()->back()
            ->with('success', 'Listing deleted successfully.');
    }
}
