<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    use HandlesAuthorization; // Permite manejar la autorización de acceso a los modelos
    public function before(?User $user, $ability){
        if($user?->is_admin && $ability === 'update'){
            return true;
        }
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true; // Permite acceso sin autenticación
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Listing $listing): bool
    {
        // // Si no hay usuario autenticado, no puede ver
        // if (!$user) {
        //     return false;
        // }
        
        // // Solo puede ver si el listing le pertenece (campo by_user_id)
        // return $user->id === $listing->by_user_id;
        if($listing->by_user_id === $user?->id){ // Si el listing le pertenece 
            return true; // Permite ver si el listing le pertenece
        }
        // return true; // Permite acceso sin autenticación
        return $listing->sold_at === null; // Permite ver si el listing no ha sido vendido
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Listing $listing): bool
    {
        return $listing->sold_at === null &&($user->id === $listing->by_user_id); // Solo puede editar si le pertenece
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->by_user_id; // Solo puede eliminar si le pertenece
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Listing $listing): bool
    {
        return true;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Listing $listing): bool
    {
        return true;
    }
}
