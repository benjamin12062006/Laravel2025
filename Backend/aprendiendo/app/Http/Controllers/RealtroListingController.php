<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\List_;

use function Pest\Laravel\delete;

class RealtroListingController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Listing::class, 'listing');
    }
    public function index(Request $request)
    {
        // dd($request->boolean('deleted'));
        // dd(Auth::user()->listings);
        $filter = [ // aqui se crea un array llamado filter
            // se obtiene el parametro 'deleted' de la request y se convierte a booleano
            // esto sirve para filtrar los listings que han sido eliminados (soft delete)
            'deleted' => $request->boolean('deleted'),
            // aqui se obtienen los parametros 'by' y 'order' de la request
            // y se agregan al array filter
            // esto sirve para ordenar los listings
            ...$request->only(['by', 'order'])
        ];
        
        $query = Auth::user()
            ->listings()
            ->filter($filter)
            ->withCount('images')
            ->withCount('offers');

        // Debug temporal - eliminar después
        // if($filter['deleted']) {
        //     dd('Deleted filter active', $query->count(), $query->paginate(10));
        // }
        
        return inertia(
            'Realtro/Index', 
            [
                'filters' => $filter, // se pasa el array filter a la vista
                'listings' => $query->paginate(4)->withQueryString() // esto sirve para mantener los parametros de la request en la url
            ]
        );
    }
    public function show(Listing $listing){
        return inertia(
            'Realtro/Show',
            [
                'listings' => $listing->load(['images', 'offers', 'offers.bidder']), // ✅ Cargar ofertas también y sus postores
            ]
        );
    }


    public function destroy(Listing $listing){
        $listing->deleteOrFail();

        return redirect()->back()
            ->with('success', 'Listing deleted successfully.');
    }
    
    public function edit(Listing $listing)
    {
        return inertia(
            'Realtro/Edit',
            [
                'listing' => $listing
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Listing $listing)
    {
        $listing->update(
            $request->validate([
                'beds' => 'required|integer|min:0|max:10',
                'baths' => 'required|integer|min:0|max:10',
                'area' => 'required|integer|min:0|max:10000',
                'city' => 'required',
                'state' => 'required',
                'country' => 'required',
                'street' => 'required',
                'price' => 'required|integer|min:0|max:1000000000',
            ])
        );
        return redirect()->route('realtro.listings.index', [], 303 )
            ->with('success', 'Listing updated successfully.');

    }
        public function create()
    {
        // $this->authorize('create', Listing::class);
        // Autoriza la acción de crear un nuevo listado utilizando la política ListingPolicy.
        return inertia('Realtro/Create'); //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $data['published_at'] = now();
        $listing = $request->user()->listings()->create([
            ...$data,
            ...$request->validate([
                'beds' => 'required|integer|min:0|max:10',
                'baths' => 'required|integer|min:0|max:10',
                'area' => 'required|integer|min:0|max:10000',
                'city' => 'required',
                'state' => 'required',
                'country' => 'required',
                'street' => 'required',
                'price' => 'required|integer|min:0|max:1000000000',
            ])
        ]);
        return redirect()->route('realtro.listings.index', [], 303 )
            ->with('success', 'Listing created successfully.');
    }

    public function restore(Listing $listing) : RedirectResponse {
        $listing->restore();
        return redirect()->back()->with('success', 'Listing restored successfully.');
    }
}
