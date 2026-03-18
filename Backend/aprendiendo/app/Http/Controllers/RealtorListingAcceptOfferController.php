<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Offer;
use Illuminate\Http\Request;

class RealtorListingAcceptOfferController extends Controller
{
    public function __invoke(Request $request, Listing $listing, Offer $offer)
    {
        $listing = $offer->listing; // Asegura que el listing sea el correcto
        $this->authorize('update', $listing); // Verifica si el usuario puede actualizar el listing
        $offer->update(['accepted_at' => now()]); // Marca la fecha de aceptación de la oferta

        $listing->sold_at = now(); // Marca la fecha de venta al aceptar la oferta
        $listing->save();

        // Rechazar todas las otras ofertas del mismo listing
        $listing->offers()
            ->where('id', '!=', $offer->id)
            ->whereNull('accepted_at')
            ->whereNull('rejected_at')
            ->update(['rejected_at' => now()]);

            return redirect()->back()
                ->with('success', "Offer #{$offer->id} accepted successfully.");
    }
}
