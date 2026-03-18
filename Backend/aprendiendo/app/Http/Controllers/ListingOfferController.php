<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Offer;
use App\Notifications\OfferMade;
use Illuminate\Http\Request;


class ListingOfferController extends Controller
{
    public function store( Listing $listing, Request $request)  {

        $this->authorize('view', $listing); // Verifica si el usuario puede ver el listing

        $validatedData = $request->validate([
            'amount' => 'required|integer|min:1|max:20000000'
        ]);

        $offer = Offer::make($validatedData);
        $offer->bidder()->associate($request->user());

        $listing->offers()->save($offer);

        $listing->owner->notify(
            new OfferMade($offer)
        );
        return redirect()->back()
            ->with('success', 'Offer created successfully.');
    }
}