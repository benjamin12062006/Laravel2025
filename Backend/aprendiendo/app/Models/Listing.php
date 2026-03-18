<?php

namespace App\Models;

use App\Http\Controllers\ListingOfferController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'beds',
        'baths',
        'area',
        'city',
        'state',
        'country',
        'street',
        'price',
        'published_at',
        'sold_at',
    ];
    protected $stortable = [ // Campos que se pueden ordenar
        'price', 'created_at'
    ];

    public function owner(): BelongsTo // Relación inversa con el modelo User
    {
        return $this->belongsTo(
            User::class,
            'by_user_id',
        );
    }

    public function images() : HasMany {
        return $this->hasMany(ListingImage::class); //  Relación uno a muchos con ListingImage
    }

    public function scopeMostRecent(EloquentBuilder $query) : EloquentBuilder{
        return $query->orderByDesc('published_at');
    }
    public function scopeFilter(EloquentBuilder $query, array $filters) : EloquentBuilder
    {
        return $query
            ->when(
                    $filters['priceFrom'] ?? false, 
                    fn ($query, $priceFrom) => $query->where('price', '>=', $priceFrom),
            )
            ->when(
                    $filters['priceTo'] ?? false, 
                    fn ($query, $priceTo) => $query->where('price', '<=', $priceTo),
            )
            ->when(
                    $filters['beds'] ?? false, 
                    fn ($query, $beds) => $query->where('beds', (int)$beds < 6 ? '=' : '>=', $beds), // Si es menor a 6, busca exacto, si es 6 o más, busca mayor o igual
            )
            ->when(
                    $filters['baths'] ?? false, 
                    fn ($query, $baths) => $query->where('baths', (int)$baths < 6 ? '=' : '>=', $baths),
            )
            ->when(
                    $filters['areaFrom'] ?? false, 
                    fn ($query, $areaFrom) => $query->where('area', '>=', $areaFrom),
            )
            ->when(
                    $filters['areaTo'] ?? false, 
                    fn ($query, $areaTo) => $query->where('area', '<=', $areaTo),
            )
            ->when(
                $filters['deleted'] ?? false,
                fn ($query, $deleted) => $query->withTrashed() // Si se solicita ver listados eliminados, incluye los eliminados
            )
            ->when(
                $filters['by'] ?? false,
                fn($query, $by) => 
                !in_array($by, $this->stortable) // Si se especifica un orden personalizado, lo aplica
                ? $query // Si no, devuelve el query sin cambios
                : $query->orderBy($by, $filters['order'] ?? 'desc' ) // Si se especifica un orden personalizado, lo aplica
            
            );
    }

    public function offers() : HasMany {
        return $this->hasMany(Offer::class);
    }

    public function scopeWithoutSold(EloquentBuilder $query) : EloquentBuilder{
        // return $query->doesntHave('offers')
        //     ->orWhereHas('offers', fn($query) => // Si tiene ofertas, verifica que no estén aceptadas ni rechazadas
        //         $query->whereNull('accepted_at')
        //             ->whereNull('rejected_at')
        //     );
        return $query->whereNull('sold_at'); // Filtra los listados que no han sido vendidos
    }
}
