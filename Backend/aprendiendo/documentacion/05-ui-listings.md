# UI de Listados Públicos

## Página de listado
- Página: `resources/js/Pages/Listing/Index.vue`.
- Controlador: `ListingController@index`.
- Props: `listings` (paginado) y `filters`.

### Filtros
- Componente: `resources/js/Pages/Listing/Index/Componentes/Filerts.vue`.
- Usa `useForm` para enviar filtros como query string (`GET /listings`).
- Mantiene `preserveState` y `preserveScroll` para UX.

### Tarjeta de listing
- Componente: `resources/js/Pages/Listing/Index/Componentes/Listing.vue`.
- Renderiza datos de la propiedad y un `ActionButton` para ver el detalle.
- Usa `useMonthlyPayment` para estimaciones de pago mensual.

### Paginación
- Componente: `resources/js/Components/UI/Pagination.vue`.
- Recibe `links` del paginator Laravel.

## Página de detalle
- Página: `resources/js/Pages/Listing/Show.vue`.
- Controlador: `ListingController@show`.
- Props: `listing`, `offerMade`.
- Carga imágenes vía relación `images`.

### Contrato de datos (simplificado)
```json
{
  "listing": {
    "id": 1,
    "price": 100000,
    "beds": 2,
    "baths": 1,
    "area": 80,
    "city": "Ciudad",
    "state": "Estado",
    "country": "País",
    "street": "Calle 123",
    "images": [
      { "id": 10, "filename": "listings/abc.jpg", "src": "/storage/listings/abc.jpg" }
    ]
  },
  "offerMade": {
    "id": 55,
    "amount": 98000,
    "created_at": "2025-08-20T12:00:00.000000Z"
  }
}
```

### Oferta
- Componente: `resources/js/Pages/Listing/Show/Components/MakeOffer.vue`.
- Envía POST a `listings.offers.store`.
- Emite eventos `offerUpdated` para recalcular pagos.

### Oferta realizada
- Componente: `resources/js/Pages/Listing/Show/Components/OfferMade.vue`.
- Muestra el monto y fecha si ya existe una oferta.

## Flujo de oferta (UI → backend)
```mermaid
sequenceDiagram
    autonumber
    participant U as Usuario
    participant V as Listing/Show.vue
    participant F as MakeOffer.vue
    participant L as Laravel
    participant DB as Base de datos

    U->>V: Ajusta monto de oferta
    V->>F: `offerUpdated` (emit)
    U->>F: Submit
    F->>L: POST /listings/{listing}/offers
    L->>DB: INSERT offers
    DB-->>L: OK
    L-->>V: Redirect + flash success
```
