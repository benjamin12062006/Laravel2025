# Pruebas

## Estructura
- `tests/Feature` contiene pruebas de autenticación y perfil generadas por Breeze.
- `tests/Unit` está disponible para pruebas unitarias.
- `tests/Pest.php` configura Pest como runner.

## Comandos
- Ejecutar todo: `php artisan test`.
- Ejecutar con Pest: `./vendor/bin/pest`.

## Observaciones
- Varias rutas de Breeze están comentadas en `routes/auth.php`.
- Si se activan esas rutas, las pruebas de `tests/Feature/Auth/*` son una buena base.

