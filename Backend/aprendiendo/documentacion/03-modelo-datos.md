# Modelo de datos (SQL/Postgres)

## Diagrama entidad-relación
```mermaid
erDiagram
    USERS ||--o{ LISTINGS : "by_user_id"
    LISTINGS ||--o{ LISTING_IMAGES : "listing_id"
    LISTINGS ||--o{ OFFERS : "listing_id"
    USERS ||--o{ OFFERS : "bidder_id"
    USERS ||--o{ NOTIFICATIONS : "notifiable_id"
```

## Tablas y campos clave

### `users`
- `id` (PK)
- `name`, `email`, `password`
- `email_verified_at`
- `is_admin` (bool)
- `created_at`, `updated_at`

### `listings`
- `id` (PK)
- `beds`, `baths`, `area`
- `city`, `state`, `country`, `street`
- `price`
- `published_at`
- `sold_at`
- `by_user_id` (FK → `users.id`)
- `deleted_at` (soft delete)
- `created_at`, `updated_at`

### `listing_images`
- `id` (PK)
- `filename`
- `listing_id` (FK → `listings.id`)
- `created_at`, `updated_at`

### `offers`
- `id` (PK)
- `listing_id` (FK → `listings.id`)
- `bidder_id` (FK → `users.id`)
- `amount`
- `accepted_at`, `rejected_at`
- `created_at`, `updated_at`

### `notifications`
- `id` (UUID PK)
- `type`
- `notifiable_id`, `notifiable_type`
- `data`
- `read_at`
- `created_at`, `updated_at`

## Compatibilidad con Postgres
- Todas las columnas numéricas son compatibles con Postgres.
- Los timestamps pueden mapearse a `timestamp` o `timestamptz` según preferencia.
- `uuid` para `notifications.id` es soportado nativamente.

## Migraciones relevantes
- `database/migrations/2025_08_01_000000_create_listings_table.php`
- `database/migrations/2025_08_03_002807_add_fields_to_listings_table.php`
- `database/migrations/2025_08_03_003414_add_fields_to_listingsupdate_table.php`
- `database/migrations/2025_08_12_195922_add_by_user_id_column_to_listings_table.php`
- `database/migrations/2025_08_17_022119_add_soft_deletes_to_listings_table.php`
- `database/migrations/2025_08_18_191119_create_listing_images_table.php`
- `database/migrations/2025_08_20_150635_create_offers_table.php`
- `database/migrations/2025_08_21_185957_add_bidder_id_to_offers_table.php`
- `database/migrations/2025_08_22_043033_add_sold_at_column_to_listings_table.php`
- `database/migrations/2025_08_22_125818_create_notifications_table.php`
