# UI de panel “Realtro”

## Listado del panel
- Página: `resources/js/Pages/Realtro/Index.vue`.
- Controlador: `RealtroListingController@index`.
- Props: `listings` (paginado) y `filters`.
- Muestra conteos de imágenes y ofertas mediante `withCount` en backend.

### Contrato de datos (simplificado)
```json
{
  "listings": {
    "data": [
      {
        "id": 1,
        "price": 120000,
        "city": "Ciudad",
        "state": "Estado",
        "country": "País",
        "beds": 3,
        "baths": 2,
        "deleted_at": null,
        "sold_at": null,
        "images_count": 4,
        "offers_count": 2
      }
    ],
    "links": []
  },
  "filters": { "deleted": false, "by": "created_at", "order": "desc" }
}
```

### Filtros del panel
- Componente: `resources/js/Pages/Realtro/Index/Components/RealtorFilters.vue`.
- Usa `router.get` con `debounce` para filtrar y ordenar sin recargar.
- Soporta flag `deleted` para incluir soft deletes.

## Crear y editar listings
- Página de creación: `resources/js/Pages/Realtro/Create.vue`.
- Página de edición: `resources/js/Pages/Realtro/Edit.vue`.
- Se apoya en `FormField` y `useForm` de Inertia.
- Validaciones se ejecutan en `RealtroListingController@store` y `@update`.

## Gestión de imágenes
- Página: `resources/js/Pages/Realtro/Images/Create.vue`.
- Controlador: `RealtorListingImageController`.
- Flujo: selección de archivos → POST → guardado en `storage` y BD.

## Ofertas recibidas
- Página: `resources/js/Pages/Realtro/Show.vue`.
- Componente: `resources/js/Pages/Realtro/Show/Offer.vue`.
- Acción de aceptar: `PUT /realtro/offer/{offer}/accept`.

## Flujo de aceptación de oferta
```mermaid
sequenceDiagram
    autonumber
    participant V as Realtor/Show.vue
    participant L as Laravel
    participant DB as Base de datos

    V->>L: PUT /realtro/offer/{offer}/accept
    L->>DB: UPDATE offers.accepted_at
    L->>DB: UPDATE listings.sold_at
    L->>DB: UPDATE offers.rejected_at (otras ofertas)
    DB-->>L: OK
    L-->>V: Redirect + flash success
```
