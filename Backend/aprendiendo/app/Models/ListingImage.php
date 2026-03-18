<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListingImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'listing_id',
    ];
    protected $appends = ['src'];

    public function listing()
    {
        return $this->belongsTo(Listing::class); // Relación inversa con el modelo Listing
    }

    public function getSrcAttribute(){ 
        return asset("storage/{$this->filename}"); // Devuelve la URL completa de la imagen
    }
}
