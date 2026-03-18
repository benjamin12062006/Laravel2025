# UI de autenticación y notificaciones

## Login
- Página: `resources/js/Pages/Auth/Login.vue`.
- Controlador: `AuthController@create` y `AuthController@store`.
- Flujo: `useForm.post(route('login.store'))` → `Auth::attempt` → `session()->regenerate`.

## Registro
- Página: `resources/js/Pages/UserAccount/CreateUser.vue`.
- Controlador: `UserAccountController@create` y `@store`.
- Evento: `Registered($user)` para disparar verificación por email.

## Verificación de email
- Página: `resources/js/Pages/Auth/VerifyEmail.vue`.
- Rutas: `/email/verify`, `/email/verify/{id}/{hash}`, `/email/verification-notification`.

## Notificaciones
- Página: `resources/js/Pages/Notification/Index.vue`.
- Controlador: `NotificationController@index`.
- Marcado como leído: `NotificationSeenController`.
- Notificación principal: `App\Notifications\OfferMade`.

### Contrato de datos (simplificado)
```json
{
  "notifications": {
    "data": [
      {
        "id": "uuid",
        "type": "App\\\\Notifications\\\\OfferMade",
        "read_at": null,
        "data": {
          "offer_id": 10,
          "listing_id": 5,
          "amount": 95000,
          "bidder_id": 3
        }
      }
    ],
    "links": []
  }
}
```

## Nota sobre módulos Breeze
- Existe scaffolding de profile en `resources/js/Pages/Profile/*` y `ProfileController`.
- Las rutas estándar de Breeze están comentadas en `routes/auth.php`.
- Si se desea activar perfiles, hay que reactivar rutas y validar componentes base.
