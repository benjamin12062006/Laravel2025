<?php

namespace App\Models;

use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Termwind\Components\Li;

class Offer extends Model
{
    use HasFactory;
    protected $fillable = ['amount', 'accepted_at', 'rejected_at', 'bidder_id']; // Define los campos que se pueden asignar de forma masiva.

    public function listing(){
        return $this->belongsTo(Listing::class, 'listing_id'); // Define la relación de que una oferta pertenece a una publicacion.
    }

    public function bidder(): BelongsTo {
        return $this->belongsTo(User::class, 'bidder_id'); // ✅ CORREGIDO: bidder_id
    }

    public function scopeByMe(Builder $query):Builder 
    {
        return $query->where('bidder_id', Auth::user()?->id); // ✅ CORREGIDO: bidder_id
    }

    public function scopeExcept(Builder $query, Offer $offer) :Builder
    {
        $query->where('id', '!=', $offer->id); // Excluye la oferta actual de los resultados
        return $query;
    }
    
};
