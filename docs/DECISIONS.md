# Casa Nativa - Decisiones técnicas

## 1. Arquitectura monolítica

Decisión:
Utilizar Laravel y Vue.js dentro del mismo proyecto.

Motivo:
Simplificar el desarrollo, mantenimiento e integración entre frontend y backend.

## 2. Base de datos

Decisión:
Utilizar MySQL 8.

Motivo:
Motor relacional adecuado para la gestión de clientes, productos, inventario, conversaciones y pedidos.

## 3. Convenciones Laravel

Decisión:
Adoptar las convenciones oficiales de Laravel para nombres de tablas, columnas, modelos y relaciones.

Motivo:
Mantener compatibilidad con Eloquent, Fortify y los componentes del framework.

## 4. Autenticación

Decisión:
Conservar Laravel Fortify y las funcionalidades de autenticación existentes.

Motivo:
Evitar implementar nuevamente funcionalidades que el starter kit ya proporciona.

## 5. Inteligencia artificial

Decisión:
Utilizar OpenAI API para el agente conversacional.

Motivo:
Permitir interpretación de mensajes, generación de respuestas y ejecución de herramientas.

Regla:
La inteligencia artificial no tendrá acceso directo para modificar la base de datos. Las operaciones deberán ejecutarse mediante servicios y validaciones de Laravel.

## 6. Automatización

Decisión:
Utilizar n8n para orquestar flujos e integraciones.

Motivo:
Facilitar la conexión entre servicios externos y automatizaciones sin trasladar las reglas de negocio fuera de Laravel.

## 7. Frontend

Decisión:
Utilizar Vue.js 3, Inertia.js y TypeScript.

Motivo:
Construir una interfaz administrativa integrada con Laravel.

## 8. Autorización por roles

Decisión:
Controlar el acceso a las rutas administrativas con un middleware propio (EnsureUserHasRole, alias `role`) apoyado en los métodos hasRole() y hasAnyRole() del modelo User. Las Gates y Policies se incorporarán cuando existan recursos de negocio (clientes, productos, pedidos).

Motivo:
El middleware resuelve quién puede entrar a una sección y es suficiente mientras solo existen roles. Las Policies aportan valor cuando hay que decidir sobre acciones concretas en un recurso.

## 9. Rutas y tipos en el frontend

Decisión:
Generar las URLs del frontend con Wayfinder (importando desde `@/routes`) y tipar en TypeScript los datos que envía cada controlador. Enviar a Inertia solo los campos necesarios, transformándolos en el controlador.

Motivo:
Evitar URLs escritas a mano, detectar desajustes entre backend y frontend en tiempo de desarrollo y no exponer datos innecesarios en la página.

## 10. Componentes de interfaz

Decisión:
Utilizar los componentes shadcn-vue (Reka UI + Tailwind) que trae el starter kit en `resources/js/components/ui`. Cuando falte un componente, agregarlo con el CLI (`npx shadcn-vue@latest add <componente>`) en lugar de instalar otra biblioteca de UI. No escribir HTML puro para tablas, formularios, etiquetas ni diálogos si existe el componente.

Motivo:
Se descartaron PrimeVue 5 (licencia comercial o Community con clave), Vuetify (estilo Material y conflicto de capas CSS con Tailwind), Element Plus y Naive UI (habría que mantener un segundo sistema de diseño junto al del starter kit).

## 11. Gestión de usuarios

Decisión:
La contraseña es obligatoria al crear y opcional al editar (si va vacía, se conserva). Los usuarios creados por un administrador quedan con el correo verificado. Cada usuario debe tener al menos un rol. Un administrador no puede quitarse a sí mismo el rol Administrador, pero sí puede ponerlo o quitarlo a otros usuarios.

Motivo:
Permitir que los usuarios nuevos ingresen sin verificación adicional y evitar que un administrador pierda su propio acceso.

## 12. Pruebas automáticas

Decisión:
Escribir las pruebas con Pest, usando una base de datos SQLite en memoria (configurada en phpunit.xml). Los casos se escriben con it().

Motivo:
Verificar cada paso sin afectar la base de datos casa_nativa.

## 13. Eliminación de usuarios

Decisión:
Un administrador no puede eliminarse a sí mismo desde el módulo de usuarios. El último administrador tampoco puede borrar su cuenta desde Configuración → Perfil.

Motivo:
Garantizar que el sistema conserve al menos un administrador.

## 14. Generación manual de rutas Wayfinder

Decisión:
Al generar las rutas a mano, usar `php artisan wayfinder:generate --with-form`.

Motivo:
Los componentes del starter kit usan las variantes `.form()`.

## 15. Permisos del módulo de clientes

Decisión:
El Administrador puede ver, crear, editar y eliminar clientes. El Vendedor y el Asesor pueden ver, crear y editar, pero no eliminar. Los permisos se aplicarán con una Policy (CustomerPolicy).

Motivo:
Permitir que el equipo comercial y de atención gestione clientes, reservando la eliminación al administrador.

## 16. Auditoría de eliminaciones

Decisión:
Eliminar usuarios y clientes de forma definitiva (sin borrado lógico) y registrar cada eliminación en la tabla deletion_audits mediante eventos y listeners de Laravel. El evento se dispara antes de eliminar, para alcanzar a leer los roles. El listener es síncrono (sin cola) y se ejecuta en la misma transacción que la eliminación. En la eliminación desde el perfil, deleted_by es el propio usuario. Las eliminaciones se hacen sobre el modelo, no con consultas masivas, porque estas no disparan eventos. Cuando existan pedidos, no se podrá eliminar un cliente que tenga pedidos ni un usuario que tenga pedidos asociados (por ejemplo, como vendedor o asesor). La restricción se aplicará con claves foráneas restrictivas y una validación en Laravel con un mensaje claro.

Motivo:
Conservar quién fue eliminado, cuándo y por quién, separando la auditoría de los controladores.

## 17. Cancelación de pedidos

Decisión:
Los pedidos no se eliminan, se cancelan. Manejarán estados, y los cambios de estado (quién y cuándo) se registrarán en order_status_histories. No requieren registro en deletion_audits.

Motivo:
Conservar el historial comercial, de inventario y de clientes.

## 18. Teléfono de clientes

Decisión:
Guardar el indicativo del país y el número en columnas separadas (phone_country_code y phone), solo con dígitos y con restricción única sobre ambas.

Motivo:
Por ahora la operación es nacional (Colombia), pero así queda preparada para otros países.

## 19. Direcciones de clientes

Decisión:
Un cliente puede guardarse sin direcciones. Si tiene direcciones, exactamente una es la principal; si no se marca ninguna, lo será la primera. La regla se aplica en Laravel, dentro de una transacción.

Motivo:
Por WhatsApp puede que al inicio solo se conozcan el nombre y el teléfono, y los pedidos necesitarán una dirección principal sin ambigüedad.

## 20. Depuración con Laravel Telescope

Decisión:
Usar Laravel Telescope solo en el entorno local, instalado como dependencia de desarrollo. Sus datos se guardan en una base SQLite propia (conexión telescope, archivo database/telescope.sqlite). Su migración vive en database/migrations/telescope y se ejecuta con: php artisan migrate --database=telescope --path=database/migrations/telescope

Motivo:
Depurar peticiones, consultas y errores sin crear tablas ni escribir registros de Telescope en la base MySQL casa_nativa.

## 21. Categorías de productos

Decisión:
Un producto puede pertenecer a varias categorías (tabla category_product) y debe tener al menos una.

Motivo:
Permitir clasificar un mismo artículo de varias formas.

## 22. Moneda de la tienda

Decisión:
La moneda (COP o USD) es una sola configuración para toda la tienda, guardada en business_settings. La cambia solo el Administrador. Al cambiarla no se convierten los precios. Los pedidos conservarán la moneda con la que se crearon.

Motivo:
Mantener todos los precios en la misma moneda sin manejar tasas de cambio.

## 23. Permisos del catálogo

Decisión:
El Administrador puede ver, crear, editar y desactivar productos y categorías. El Vendedor y el Asesor solo pueden ver.

Motivo:
Controlar los precios y el contenido del catálogo desde un solo rol.

## 24. Desactivación de productos

Decisión:
Los productos no se eliminan; se desactivan con is_active.

Motivo:
Conservar las referencias de pedidos y movimientos de inventario.
