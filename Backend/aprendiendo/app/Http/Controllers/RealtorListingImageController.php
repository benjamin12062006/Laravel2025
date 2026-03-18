<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RealtorListingImageController extends Controller
{
    public function create(Listing $listing)  {
        $listing->load('images'); // Carga la relación images del modelo Listing
        return inertia(
            'Realtro/Images/Create', 
            ['listing' =>$listing] // Se pasa el modelo Listing a la vista
            );
        }

    public function store(Listing $listing, Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'uploaded|mimes:jpg,jpeg,png,webp|max:5000',
        ], [
            'images.required' => 'Please upload at least one image.',
            'images.*.uploaded' => 'The file failed to upload. The file may be too large or a server error occurred.',
            'images.*.mimes' => 'The file must be a valid image (jpg, jpeg, png, webp).',
            'images.*.max' => 'The file may not be greater than 5MB.',
        ]);

        foreach ($request->file('images') as $file) {
            $path = $file->store('listings', 'public');
            $listing->images()->create([
                'filename' => $path,
            ]);
        }

        return redirect()->back()->with('success', 'Images uploaded successfully.');
    }

    public function destroy( $listing, ListingImage $image )  
    {
        // LÍNEA 1: Borrar el archivo físico
        // Como $image es un objeto completo, podemos acceder a su propiedad 'filename'.
        // Esta línea le dice a Laravel: "Usa el disco de almacenamiento 'public' 
        // (configurado en config/filesystems.php, usualmente apunta a storage/app/public)
        // y elimina el archivo físico cuyo nombre está en $image->filename".
        Storage::disk('public')->delete($image->filename); 

        // LÍNEA 2: Borrar el registro de la base de datos
        // Esta línea ejecuta una consulta SQL DELETE.
        // Le dice a Eloquent: "Busca en la tabla 'listing_images' el registro
        // que corresponde a este objeto ($image) y elimínalo".
        $image->delete();

        // LÍNEA 3: Redirigir con un mensaje
        // Devuelve al usuario a la página desde la que vino y añade un mensaje
        // de éxito a la sesión para que se muestre en la siguiente vista.
        return redirect()->back()->with('success', 'Image deleted successfully.');
    }

}