# Casa Nativa - Base de datos

## 1. Configuración

- Motor: MySQL
- Versión: 8.0
- Base de datos: casa_nativa

Base auxiliar: database/telescope.sqlite (conexión telescope), usada solo por Laravel Telescope en local.

## 2. Convenciones

Se utilizarán las convenciones nativas de Laravel:

- Tablas: plural y snake_case.
- Columnas: snake_case.
- Modelos: singular y PascalCase.
- Claves primarias: id.
- Claves foráneas: nombre_de_modelo_id.
- Fechas: created_at y updated_at.

## 3. Tablas implementadas

### users

Tabla de usuarios del sistema. Utiliza la estructura original de Laravel y conserva la compatibilidad con Fortify.

Campos principales:

- id
- name
- email
- email_verified_at
- password
- two_factor_secret
- two_factor_recovery_codes
- two_factor_confirmed_at
- remember_token
- created_at
- updated_at

### passkeys

Almacena las credenciales passkey (WebAuthn) de los usuarios. Es creada por el starter kit y utilizada por la autenticación con passkeys.

Campos:

- id
- user_id
- name
- credential_id
- credential
- last_used_at
- created_at
- updated_at

Restricciones:

- credential_id único.
- user_id con clave foránea a users (eliminación en cascada).

### roles

Almacena los perfiles de acceso disponibles.

Campos:

- id
- name
- description
- created_at
- updated_at

Datos iniciales (RoleSeeder, idempotente mediante updateOrCreate por name):

- Administrador
- Vendedor
- Asesor

### role_user

Tabla intermedia para establecer la relación muchos a muchos entre usuarios y roles.

Campos:

- id
- user_id
- role_id
- created_at
- updated_at

Restricciones:

- Combinación user_id y role_id única.
- user_id y role_id con clave foránea (eliminación en cascada).

### customers

- id
- name (obligatorio)
- phone_country_code (obligatorio, solo dígitos, por defecto 57)
- phone (obligatorio, solo dígitos)
- email (opcional)
- notes (opcional)
- created_at
- updated_at

Restricciones:

- Combinación phone_country_code y phone única.

### customer_addresses

- id
- customer_id (clave foránea a customers, eliminación en cascada)
- address (obligatorio)
- city (obligatorio)
- reference (opcional)
- is_default (por defecto falso; si el cliente tiene direcciones, exactamente una es la principal; la regla se aplica en Laravel, ver decisión 19)
- created_at
- updated_at

### deletion_audits

Registro de usuarios y clientes eliminados. No usa created_at ni updated_at.

- id
- original_id (ID que tenía el usuario o cliente)
- type (user o customer)
- roles (roles que tenía el usuario; vacío para clientes)
- name
- email (opcional)
- phone (opcional; los usuarios no tienen)
- deleted_by (ID de quien eliminó, sin clave foránea; vacío si no hay usuario, por ejemplo desde consola)
- deleted_at

### Catálogo y configuración

- categories: id, name (único), description (opcional), is_active, created_at, updated_at.
- products: id, sku (único), name, description (opcional), price (decimal 12,2), is_active, created_at, updated_at.
- category_product: id, product_id, category_id, created_at, updated_at. Combinación product_id y category_id única; ambas con clave foránea.
- product_images: id, product_id (clave foránea), path, is_primary, sort_order, created_at, updated_at.
- business_settings: id, currency (COP o USD, por defecto COP), created_at, updated_at. Una sola fila para toda la tienda.

Eliminación: al borrar un producto se borran sus imágenes y sus filas en category_product; una categoría con productos no se puede borrar (restrict).

## 4. Relaciones

### User

- Pertenece a muchos roles.
- Tiene muchas passkeys.

### Role

- Pertenece a muchos usuarios.

Relación User - Role implementada mediante belongsToMany de Eloquent con withTimestamps(). Verificada en ambas direcciones.

### Customer

- Tiene muchas direcciones (addresses).

### CustomerAddress

- Pertenece a un cliente (customer).

### Category y Product

- Relación muchos a muchos (categories y products) con withTimestamps().
- Product tiene muchas imágenes (ProductImage), ordenadas por sort_order.

## 5. Tablas pendientes

- inventory_movements
- conversations
- conversation_messages
- conversation_events
- whatsapp_webhook_events
- ai_configurations
- knowledge_articles
- ai_interactions
- ai_tool_executions
- customer_orders
- order_items
- order_status_histories
- content_generations
- system_logs

Estas tablas se implementarán progresivamente conforme avance el proyecto.

## 6. Consideraciones

- Las operaciones de inventario deberán ejecutarse mediante transacciones.
- Los pedidos conservarán una copia del nombre y precio del producto, y de la moneda de la tienda.
- Los mensajes de WhatsApp deberán permitir identificar eventos duplicados.
- Las claves API se almacenarán en variables de entorno y no en la base de datos.
