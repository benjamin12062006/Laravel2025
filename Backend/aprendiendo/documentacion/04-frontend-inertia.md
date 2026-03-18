# Frontend con Inertia + Vue

## Entry points
- `resources/views/app.blade.php` Esqueleto HTML que carga Inertia y Vite.
- `resources/js/app.ts` Inicializa Vue, Inertia y Ziggy. Aplica `MainLayout` por defecto.
- `resources/js/bootstrap.ts` Configura Axios y headers AJAX.

## Resolución de páginas
Inertia resuelve cada página con `resolvePageComponent` y busca en `resources/js/Pages/**`. Si un componente no define `layout`, se inyecta `MainLayout` automáticamente.

```mermaid
flowchart LR
    A[Route Laravel] --> B[Inertia::render("Pages/Componente")]
    B --> C[app.ts resolvePageComponent]
    C --> D[Vue Page en resources/js/Pages]
    D --> E[Render en MainLayout]
```

## Layout principal
- `resources/js/Layouts/MainLayout.vue` define navegación, login/logout y notificaciones.
- Consume `page.props.user` y `page.props.flash`.

## Shared props y navegación
- `HandleInertiaRequests` comparte `flash.success` y `user` en `page.props`.
- `MainLayout` consume `page.props.user` para menú y notificaciones.
- `Link` de Inertia maneja navegación sin recargar la página.

## Formularios y validación
- `useForm` de Inertia envía datos y recibe errores desde Laravel.
- Los errores se exponen en `form.errors` y se muestran en la UI.

## Contrato UI-Backend (conceptual)
- Cada ruta Laravel devuelve un componente y un `props` JSON.
- La UI no necesita conocer SQL, solo consume props estructurados.
- Para migrar a otro backend, se mantiene el mismo esquema de props.

## Librerías y utilidades usadas
- `@inertiajs/vue3` para navegación, formularios y acceso a props.
- `tightenco/ziggy` para rutas en frontend.
- `nprogress` para indicar progreso en navegación/subida de imágenes.
- `lodash` para `debounce` en filtros.
