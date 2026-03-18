# Backend Laravel

## Dependencias base
- Laravel 10, PHP ^8.1.
- Inertia Laravel, Ziggy, Breeze, Sanctum.
- Notificaciones y colas integradas en Laravel.

## Rutas principales (routes/web.php)
| Ruta | Método | Controlador/Acción | Inertia Page | Notas |
| --- | --- | --- | --- | --- |
| `/` | GET | Closure | `Welcome` | Componente no visible en `resources/js/Pages` actualmente. |
| `/Index` | GET | `IndexController@index` | `Index/Index` | Página simple de prueba. |
| `/Show` | GET | `IndexController@show` | `Index/show` | Página simple de navegación. |
| `/listings` | GET | `ListingController@index` | `Listing/Index` | Listado público con filtros y paginación. |
| `/listings/{listing}` | GET | `ListingController@show` | `Listing/Show` | Detalle del listing y oferta. |
| `/listings/{listing}/offers` | POST | `ListingOfferController@store` | N/A | Crea oferta para listing. |
| `/notification` | GET | `NotificationController@index` | `Notification/Index` | Listado de notificaciones. |
| `/notification/{notification}/seen` | PUT | `NotificationSeenController` | N/A | Marca notificación como leída. |
| `/login` | GET | `AuthController@create` | `Auth/Login` | Login de usuario. |
| `/login` | POST | `AuthController@store` | N/A | Autenticación. |
| `/logout` | DELETE | `AuthController@destroy` | N/A | Logout. |
| `/email/verify` | GET | Closure | `Auth/VerifyEmail` | Aviso de verificación. |
| `/email/verify/{id}/{hash}` | GET | Closure | N/A | Verifica email firmado. |
| `/email/verification-notification` | POST | Closure | N/A | Reenvía verificación. |
| `/user-account` | GET | `UserAccountController@create` | `UserAccount/CreateUser` | Registro de usuario. |
| `/user-account` | POST | `UserAccountController@store` | N/A | Crea cuenta y loguea. |
| `/realtro/listings` | GET | `RealtroListingController@index` | `Realtro/Index` | Panel de listings del realtor. |
| `/realtro/listings/create` | GET | `RealtroListingController@create` | `Realtro/Create` | Formulario de alta. |
| `/realtro/listings` | POST | `RealtroListingController@store` | N/A | Guarda listing. |
| `/realtro/listings/{listing}` | GET | `RealtroListingController@show` | `Realtro/Show` | Detalle con ofertas. |
| `/realtro/listings/{listing}/edit` | GET | `RealtroListingController@edit` | `Realtro/Edit` | Formulario de edición. |
| `/realtro/listings/{listing}` | PUT | `RealtroListingController@update` | N/A | Actualiza listing. |
| `/realtro/listings/{listing}` | DELETE | `RealtroListingController@destroy` | N/A | Soft delete. |
| `/realtro/listings/{listing}/restore` | PUT | `RealtroListingController@restore` | N/A | Restaura listing eliminado. |
| `/realtro/offer/{offer}/accept` | PUT | `RealtorListingAcceptOfferController` | N/A | Acepta oferta y marca sold. |
| `/realtro/listings/{listing}/images` | GET | `RealtorListingImageController@create` | `Realtro/Images/Create` | UI de imágenes. |
| `/realtro/listings/{listing}/images` | POST | `RealtorListingImageController@store` | N/A | Subida de imágenes. |
| `/realtro/listings/{listing}/images/{image}` | DELETE | `RealtorListingImageController@destroy` | N/A | Borrado de imagen. |

## Controladores y responsabilidades
- `IndexController` Render de páginas simples de prueba.
- `ListingController` Listado público y detalle de listings. Aplica filtros con scopes.
- `ListingOfferController` Crea una oferta y dispara notificación al dueño.
- `RealtroListingController` CRUD completo para listings del usuario autenticado, con soft delete y restore.
- `RealtorListingImageController` Alta y baja de imágenes en storage y BD.
- `RealtorListingAcceptOfferController` Acepta ofertas, marca `sold_at` y rechaza otras.
- `AuthController` Login y logout.
- `UserAccountController` Registro y evento `Registered` para email de verificación.
- `NotificationController` Index de notificaciones.
- `NotificationSeenController` Marca como leídas.

## Policies y autorización
- `ListingPolicy` Controla `view`, `update`, `delete`, con regla especial para admin en `update`.
- `NotificationPolicy` Permite actualizar notificaciones propias.

## Modelos y scopes
- `Listing` Relaciones con `User`, `ListingImage`, `Offer` y scopes `mostRecent`, `filter`, `withoutSold`.
- `Offer` Relación con `Listing` y `User` (`bidder`), scope `byMe`.
- `ListingImage` Accesor `src` para URL pública.
- `User` Implementa `MustVerifyEmail`, relación `listings` y mutator de password.

## Notificaciones
- `OfferMade` envía por `database` y `mail`.
- Si el envío de email falla por límites externos, las notificaciones de base de datos siguen funcionando.

## Middleware y props compartidas
- `HandleInertiaRequests` comparte `flash.success` y `user` con `notificationCount` en todas las páginas.

## Artisan y operaciones comunes
- Migraciones: `php artisan migrate`.
- Storage público: `php artisan storage:link`.
- Listar rutas: `php artisan route:list`.
- Generar recursos: `php artisan make:model -m`, `php artisan make:controller`, `php artisan make:policy`.
