# Casa Nativa - Estado del proyecto

Última actualización: 30 de diciembre de 2026.

## 1. Estado general

Proyecto en etapa inicial de desarrollo del módulo de administración. Los módulos de usuarios y de clientes (etapas A a D de cada uno) están completados y verificados.

## 2. Entorno configurado

- [x] PHP 8.4.12
- [x] Composer 2.8.10
- [x] Node.js 22.14.0
- [x] npm 10.9.2
- [x] MySQL 8.0.43
- [x] Laravel 13.43.0
- [x] Vue.js 3
- [x] Inertia.js 3
- [x] TypeScript
- [x] Tailwind CSS 4
- [x] shadcn-vue (Reka UI): componentes en `resources/js/components/ui`

## 3. Base de datos

- [x] Crear base de datos casa_nativa.
- [x] Configurar conexión MySQL.
- [x] Ejecutar migraciones originales de Laravel.
- [x] Crear y ejecutar migración de roles.
- [x] Crear y ejecutar migración role_user (verificada: restricción única y claves foráneas con cascada).
- [x] Crear modelo Role.
- [x] Crear y ejecutar RoleSeeder (roles: Administrador, Vendedor, Asesor).
- [x] Documentar tabla passkeys en DATABASE.md.
- [x] Crear y ejecutar migración deletion_audits.
- [x] Crear y ejecutar migraciones customers y customer_addresses (verificadas: índice único phone_country_code + phone y clave foránea con cascada).
- [x] Crear modelos Customer y CustomerAddress, sus factories y relaciones (verificadas en tinker).

## 4. Administración

- [x] Modelo User existente.
- [x] Autenticación con Laravel Fortify.
- [x] Autenticación de dos factores.
- [x] Integración de passkeys.
- [x] Relaciones User - Role y Role - User verificadas en tinker (con timestamps).
- [x] Métodos hasRole() y hasAnyRole() en User.
- [x] Middleware EnsureUserHasRole con alias `role` (registrado en bootstrap/app.php).
- [x] Usuario administrador de prueba: admin@casanativa.test con rol Administrador.
- [x] Listado de usuarios: Admin\UserController@index, ruta admin.users.index protegida con auth, verified y role:Administrador.
- [x] Página resources/js/pages/admin/users/Index.vue con tabla, roles y paginación.
- [x] Refactorizar Index.vue con componentes shadcn-vue (se agregó el componente table).
- [x] Crear y editar usuarios con asignación de roles.
- [x] Eliminar usuarios con reglas de seguridad.
- [x] Auditoría de eliminación de usuarios con evento y listener (listado y perfil).
- [x] CustomerPolicy según la decisión 15 (4 pruebas Pest en CustomerPolicyTest).
- [x] Listado de clientes: Admin\CustomerController@index, ruta admin.customers.index protegida con auth, verified y CustomerPolicy.
- [x] Página resources/js/pages/admin/customers/Index.vue con tabla, búsqueda (nombre, correo o teléfono) y paginación.
- [x] Enlace "Clientes" en la barra lateral (visible según CustomerPolicy, mediante auth.canViewCustomers).
- [x] Pruebas del listado en CustomerListTest (10 pruebas Pest) y verificación en el navegador.
- [x] Crear y editar clientes: CustomerRequest, acción SaveCustomer y métodos create, store, edit y update de CustomerController.
- [x] Formulario CustomerForm.vue (componente textarea), páginas Create.vue y Edit.vue y tipo en resources/js/types/customer.ts.
- [x] Botones "Nuevo cliente" y "Editar" en el listado.
- [x] Regla de dirección principal según la decisión 19.
- [x] Pruebas de guardado en CustomerSaveTest (8 pruebas Pest) y verificación en el navegador.
- [x] Eliminar clientes (solo Administrador): CustomerController@destroy, DeleteCustomerDialog.vue y avisos al crear, editar y eliminar.
- [x] Auditoría de eliminación de clientes: evento CustomerDeleting y listener RecordCustomerDeletionAudit.
- [x] Pruebas de eliminación en CustomerDeleteTest y verificación en el navegador.
- [x] Migraciones, modelos, relaciones y factories del catálogo (verificados en tinker).
- [x] ProductPolicy, CategoryPolicy y BusinessSettingPolicy (7 pruebas Pest en CatalogPolicyTest).
- [x] Listado de productos (backend): Admin\ProductController@index, ruta admin.products.index y ProductListTest (5 pruebas Pest).
- [ ] Página resources/js/pages/admin/products/Index.vue y tipo en resources/js/types/product.ts (por validar).
- [ ] Enlace "Productos" en la barra lateral, mediante auth.canViewProducts (por validar).
- [ ] Policies para los demás recursos de negocio (pedidos).
- [x] Enlace "Usuarios" en la barra lateral (visible solo para administradores).

## 5. Etapas por módulo

### Etapas del módulo de usuarios

| Etapa | Alcance                                                                   | Estado     |
| ----- | ------------------------------------------------------------------------- | ---------- |
| A     | Roles, relación User - Role y autorización por middleware                 | Completada |
| B     | Listado de usuarios (controlador, ruta y página Index.vue con shadcn-vue) | Completada |
| C     | Crear y editar usuarios con asignación de roles                           | Completada |
| D     | Eliminar usuarios con reglas de seguridad                                 | Completada |

Pasos de la Etapa C:

- [x] C.1 Backend: rutas, FormRequest y métodos create, store, edit y update del controlador.
- [x] C.2 Formulario Vue: páginas de crear y editar con un componente de formulario compartido.
- [x] C.3 Integración: botones "Nuevo usuario" y "Editar" en el listado, y verificación completa.

### Etapas del módulo de clientes

| Etapa | Alcance                                           | Estado     |
| ----- | ------------------------------------------------- | ---------- |
| A     | Migraciones, modelos, relaciones y CustomerPolicy | Completada |
| B     | Listado de clientes con búsqueda y paginación     | Completada |
| C     | Crear y editar clientes con sus direcciones       | Completada |
| D     | Eliminar clientes (solo Administrador)            | Completada |

### Etapas del módulo de catálogo de productos

| Etapa | Alcance                                                                 | Estado     |
| ----- | ----------------------------------------------------------------------- | ---------- |
| A     | Migraciones, modelos, relaciones, factories y Policies                  | Completada |
| B     | Listado de productos con búsqueda, filtro por categoría y paginación    | En curso   |
| C     | Crear y editar productos, categorías e imágenes, y configurar la moneda | Pendiente  |
| D     | Desactivar productos y categorías                                       | Pendiente  |

## 6. Próximas tareas

- [x] Instalar y verificar Laravel Telescope con base SQLite propia (decisión 20).

1. Desarrollar el catálogo de productos.
2. Implementar inventario.

## 7. Punto de continuación

Etapa B del módulo de catálogo de productos en curso. Antes de avanzar a la Etapa C, validar la página del listado y el enlace de la barra lateral:

- [ ] Las rutas están generadas (`php artisan wayfinder:generate --with-form`) y el componente select existe.
- [ ] `canViewProducts` se comparte en HandleInertiaRequests y el enlace "Productos" aparece.
- [ ] La página carga desde el navegador sin errores en la consola.
- [ ] La búsqueda por nombre o SKU y el filtro por categoría funcionan, también combinados.
- [ ] El precio se muestra con la moneda de la tienda.
- [ ] La paginación funciona y conserva los filtros (requiere más de 10 productos).

Pendiente para cuando existan pedidos: impedir la eliminación de clientes o usuarios con pedidos asociados (decisión 16).

Para levantar el entorno basta con `composer run dev` en una sola terminal.
