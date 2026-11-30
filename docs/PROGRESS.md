# Casa Nativa - Estado del proyecto

Última actualización: 30 de noviembre de 2026.

## 1. Estado general

Proyecto en etapa inicial de desarrollo del módulo de administración. La base de roles y la autorización por middleware están verificadas, y el listado de usuarios funciona.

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

## 3. Base de datos

- [x] Crear base de datos casa_nativa.
- [x] Configurar conexión MySQL.
- [x] Ejecutar migraciones originales de Laravel.
- [x] Crear y ejecutar migración de roles.
- [x] Crear y ejecutar migración role_user (verificada: restricción única y claves foráneas con cascada).
- [x] Crear modelo Role.
- [x] Crear y ejecutar RoleSeeder (roles: Administrador, Vendedor, Asesor).
- [x] Documentar tabla passkeys en DATABASE.md.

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
- [ ] Crear y editar usuarios con asignación de roles.
- [ ] Eliminar usuarios con reglas de seguridad.
- [ ] Autorización con Gates/Policies (pendiente hasta tener recursos de negocio).
- [ ] Enlace "Usuarios" en la barra lateral (visible solo para administradores).

## 5. Próximas tareas

1. Etapa C: crear y editar usuarios, incluyendo asignación de roles (FormRequest, validaciones, formulario Vue).
2. Etapa D: eliminar usuarios con reglas (por ejemplo, no borrar al último administrador ni a uno mismo).
3. Agregar el enlace de usuarios a la navegación.
4. Continuar con el módulo de clientes.
5. Desarrollar el catálogo de productos.
6. Implementar inventario.

## 6. Punto de continuación

Retomar en la Etapa C de la gestión de usuarios: crear y editar usuarios con asignación de roles. No avanzar a la Etapa D hasta verificar la C.

Para esta etapa se necesitan las rutas Wayfinder de `admin/users` (se generan con `php artisan wayfinder:generate`). Antes de escribir los formularios conviene revisar con `Get-ChildItem resources/js/components/ui` qué componentes de formulario trae el starter kit.
