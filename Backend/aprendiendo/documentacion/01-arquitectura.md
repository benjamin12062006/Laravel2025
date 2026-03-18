# Arquitectura del proyecto

## Visión general
Este proyecto es un monolito Laravel con frontend en Vue 3 usando Inertia. No hay un API REST “externo” separado, sino que el backend entrega componentes y datos a la UI mediante `Inertia::render`, y la UI hace acciones con `useForm` hacia rutas Laravel.

## Flujo principal (request → UI)
```mermaid
sequenceDiagram
    autonumber
    participant U as Usuario
    participant B as Navegador
    participant L as Laravel (routes/controllers)
    participant M as Modelos Eloquent
    participant DB as Base de datos (SQL/Postgres)
    participant I as Inertia
    participant V as Vue (Page)

    U->>B: Navega /listings
    B->>L: GET /listings
    L->>M: Listing::mostRecent()->filter()->withoutSold()
    M->>DB: SELECT listings + filtros
    DB-->>M: Filas
    M-->>L: Collection + paginator
    L-->>I: Inertia::render('Listing/Index', props)
    I-->>B: JSON props + nombre de componente
    B->>V: Render de Listing/Index.vue
```

## Flujo de acción (UI → backend)
```mermaid
sequenceDiagram
    autonumber
    participant V as Vue (useForm)
    participant L as Laravel
    participant DB as Base de datos

    V->>L: POST /listings/{listing}/offers
    L->>DB: INSERT offers
    DB-->>L: OK
    L-->>V: Redirect + flash success
```

## Capas y carpetas clave
- `app/` Lógica de negocio, controladores, modelos, policies, notificaciones.
- `config/` Configuración del framework (mail, filesystems, auth, etc.).
- `routes/` Definición de rutas HTTP y middlewares.
- `database/` Migraciones, seeders y factories.
- `resources/js/` UI Vue, componentes, páginas y composables.
- `resources/views/` HTML base de Inertia (`app.blade.php`).
- `funcionamiento/` Documentos y capturas de flujo.

## Responsabilidades por capa
- Rutas definen el contrato HTTP y la seguridad (`auth`, `verified`).
- Controladores orquestan validación, autorización y respuesta Inertia.
- Modelos encapsulan relaciones, scopes y reglas de acceso a datos.
- Policies definen permisos de acceso a recursos.
- Vue Pages renderizan vistas, y Components/Composables concentran UI y lógica reutilizable.
