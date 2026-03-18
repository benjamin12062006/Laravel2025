# Almacenamiento e imágenes

## Estructura de archivos
- Storage físico en `storage/app/public/listings`.
- Enlace simbólico público en `public/storage` vía `php artisan storage:link`.
- Disco `public` configurado en `config/filesystems.php`.

## Backend
- `RealtorListingImageController@store` guarda archivos en disco `public` y crea registros en `listing_images`.
- `RealtorListingImageController@destroy` borra archivo físico y registro.
- `ListingImage` agrega atributo `src` con `asset("storage/{filename}")` para exponer URL.

## Frontend
- UI de imágenes: `resources/js/Pages/Realtro/Images/Create.vue`.
- Muestra imágenes con `image.src` y permite borrar con método DELETE.

## Flujo de subida
```mermaid
sequenceDiagram
    autonumber
    participant U as Usuario
    participant V as Realtor/Images/Create.vue
    participant L as Laravel
    participant FS as Storage (public)
    participant DB as Base de datos

    U->>V: Selecciona archivos
    V->>L: POST /realtro/listings/{listing}/images
    L->>FS: Guarda archivos
    L->>DB: INSERT listing_images
    DB-->>L: OK
    L-->>V: Redirect + flash success
```

## Documento detallado
- `funcionamiento/FLUJO_IMAGENES_EXPLICACION.md` contiene un paso a paso más extenso.
