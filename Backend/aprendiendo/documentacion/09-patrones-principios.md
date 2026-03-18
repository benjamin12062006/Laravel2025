# Patrones y principios aplicados

## Patrones de diseño presentes
- MVC de Laravel para separar rutas, controladores y modelos.
- Active Record con Eloquent para persistencia y relaciones.
- Policy-based Authorization para permisos de recursos.
- Notifications para eventos de negocio (ofertas).
- Component-based UI con Vue para reutilización visual.
- Inertia como patrón de “Server-Driven UI” con props JSON.

## Principios SOLID (aplicación práctica)
- Responsabilidad única: controllers orquestan, modelos consultan y mutan datos.
- Abierto/Cerrado: filtros y ordenamiento se extienden con scopes (`filter`, `mostRecent`, `withoutSold`).
- Sustitución de Liskov: se respeta el contrato de `MustVerifyEmail` en `User`.
- Segregación de interfaces: policies independientes por recurso.
- Inversión de dependencias: todavía ligera; se puede fortalecer con servicios y adaptadores.

## Adaptabilidad a otros backends
La UI no conoce SQL ni Eloquent. Solo consume props y dispara acciones HTTP. Para cambiar de backend sin romper la UI, se recomienda:
- Definir contratos de datos estables para `Listing`, `Offer`, `ListingImage`, `Notification`.
- Encapsular llamadas HTTP en un módulo de “API client” en frontend.
- Crear adaptadores por backend y mantener una interfaz común.

### Ejemplo de contrato sugerido (conceptual)
- `ListingApi.list()` retorna `{ data, links, meta }`.
- `ListingApi.show(id)` retorna `listing` con `images`.
- `OfferApi.create(listingId, payload)` retorna oferta creada.
- `NotificationApi.list()` retorna paginado.

### Ubicación recomendada para adaptadores
- `resources/js/services/` para clientes HTTP y adaptadores.
- `resources/js/types/` para contratos de datos (TypeScript).

