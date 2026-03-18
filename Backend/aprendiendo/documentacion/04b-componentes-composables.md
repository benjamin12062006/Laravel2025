# Componentes y composables

## Componentes UI
Ubicados en `resources/js/Components/UI` y `resources/js/Components`.

### Ejemplos de componentes reutilizables
- `ActionButton.vue` Botón que puede renderizar `<button>` o `<Link>` de Inertia.
- `FormField.vue` Entrada genérica con label y errores.
- `Pagination.vue` Render de paginación basado en `links` del paginator.
- `ListingImage.vue` Imagen con placeholder.
- `Price.vue` Render de montos con formato.
- `BoxCagada.vue` Contenedor visual con slot de header y contenido.

### Componentes de dominio
- `ListingAddress.vue` Muestra dirección del listing.
- `ListingSpace.vue` Muestra beds/baths/area.

## Composables
- `resources/js/composables/useMonthlyPayment.ts` Calcula cuota mensual, total pagado e interés.
- Usa `Ref` o números planos, y `computed` para reactividad.

## Stores
- `resources/js/stores/` existe como espacio para estado global.
- `timer.ts` está vacío y puede usarse para futuros stores.

## Tipos y helpers
- `resources/js/types/` contiene definiciones TypeScript básicas.

## Nota sobre carpeta `lib`
- No hay carpeta `lib` en este proyecto.
- La lógica compartida está en `composables`, `Components` y, si se agregan, `services`.
