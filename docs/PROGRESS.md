# Casa Nativa - Estado del proyecto

Última actualización: 30 de noviembre de 2026.

## 1. Estado general

Proyecto en etapa inicial de desarrollo del módulo de administración. La base de roles y la autorización por middleware están verificadas, y el listado de usuarios funciona con los componentes shadcn-vue del starter kit.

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
- [ ] Crear y editar usuarios con asignación de roles.
- [ ] Eliminar usuarios con reglas de seguridad.
- [ ] Autorización con Gates/Policies (pendiente hasta tener recursos de negocio).
- [ ] Enlace "Usuarios" en la barra lateral (visible solo para administradores).

## 5. Etapas del módulo de usuarios

| Etapa | Alcance | Estado |
|---|---|---|
| A | Roles, relación User - Role y autorización por middleware | Completada |
| B | Listado de usuarios (controlador, ruta y página Index.vue con shadcn-vue) | Completada |
| C | Crear y editar usuarios con asignación de roles | Pendiente |
| D | Eliminar usuarios con reglas de seguridad | Pendiente |

Pasos de la Etapa C:

- [ ] C.1 Backend: rutas, FormRequest y métodos create, store, edit y update del controlador.
- [ ] C.2 Formulario Vue: páginas de crear y editar con un componente de formulario compartido.
- [ ] C.3 Integración: botones "Nuevo usuario" y "Editar" en el listado, y verificación completa.

## 6. Próximas tareas

1. Etapa C: crear y editar usuarios, incluyendo asignación de roles (pasos C.1 a C.3).
2. Etapa D: eliminar usuarios con reglas (por ejemplo, no borrar al último administrador ni a uno mismo).
3. Agregar el enlace de usuarios a la navegación.
4. Continuar con el módulo de clientes.
5. Desarrollar el catálogo de productos.
6. Implementar inventario.

## 7. Punto de continuación

Retomar en la Etapa C, paso C.1 (backend de crear y editar usuarios). No avanzar a la Etapa D hasta verificar la Etapa C completa.

Para empezar C.1 se necesita la salida de `php artisan route:list --name=admin.users` y el contenido de `app/Http/Controllers/Admin/UserController.php`. Antes de C.2, generar las rutas Wayfinder de `admin/users` con `php artisan wayfinder:generate`.

Componentes de formulario disponibles en `resources/js/components/ui`: input, label, select, checkbox, sonner.
