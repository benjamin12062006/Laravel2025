# Documentación del proyecto (Laravel + Inertia + Vue)

## Objetivo
Esta documentación explica cómo funciona el proyecto actual en Laravel con Vue e Inertia, cómo se organiza el backend, cómo se comunica la UI con la API del backend y qué partes están pensadas para ser adaptables a otros backends (SQL/Postgres u otros).

## Arranque rápido (local)
1. Instalar dependencias PHP.

```bash
composer install
```

2. Instalar dependencias frontend.

```bash
npm install
```

3. Configurar variables de entorno.

```bash
cp .env.example .env
php artisan key:generate
```

4. Configurar base de datos y migraciones.

```bash
php artisan migrate
```

5. Habilitar storage público (imágenes).

```bash
php artisan storage:link
```

6. Levantar el proyecto.

```bash
php artisan serve
npm run dev
```

## Índice de documentos
- `documentacion/01-arquitectura.md` Visión general, flujo de datos y diagramas.
- `documentacion/02-backend-laravel.md` Backend Laravel, rutas, controladores, policies y Artisan.
- `documentacion/03-modelo-datos.md` Modelo de datos, migraciones y relación SQL/Postgres.
- `documentacion/04-frontend-inertia.md` Inertia + Vue, composición de páginas y contrato UI-Backend.
- `documentacion/04b-componentes-composables.md` Componentes UI, composables y estructura de reuso.
- `documentacion/05-ui-listings.md` UI de listados públicos y flujo de ofertas.
- `documentacion/06-ui-realtro-dashboard.md` UI de panel “Realtro”, CRUD, imágenes y ofertas.
- `documentacion/07-ui-auth-notificaciones.md` UI de login, registro, verificación y notificaciones.
- `documentacion/08-storage-imagenes.md` Flujo de imágenes en backend y frontend.
- `documentacion/09-patrones-principios.md` Patrones y principios aplicados, adaptabilidad a otros backends.
- `documentacion/10-tests.md` Estructura de pruebas y comandos.

## Material existente
- `funcionamiento/FLUJO_IMAGENES_EXPLICACION.md` Documento detallado del flujo de imágenes.
- `funcionamiento/*.png` Capturas de UI para referencia visual.
