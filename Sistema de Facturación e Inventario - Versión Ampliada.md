# Sistema de Facturación e Inventario - Versión Ampliada

## Descripción
Sistema web completo para la gestión de facturación e inventario desarrollado en PHP y MySQL, diseñado para funcionar con XAMPP. Esta versión ampliada incluye gestión de clientes, proveedores, vendedores, productos y una sección de tienda completa.

## Características Principales

### Autenticación y Roles
- **Usuario Invitado**: `invitado` / `invitado` (rol administrador)
- **Roles disponibles**: Administrador y Operador
- **Control de acceso**: Diferentes permisos según el rol del usuario

### Funcionalidades Ampliadas
- **Panel de Control**: Dashboard con estadísticas completas y accesos rápidos
- **Gestión de Usuarios**: CRUD completo (solo administradores)
- **Gestión de Clientes**: Base de datos completa de clientes con información de contacto
- **Gestión de Proveedores**: Registro y administración de proveedores con datos de contacto
- **Gestión de Vendedores**: Control de vendedores del sistema
- **Gestión de Productos**: Catálogo completo con control de inventario y ajustes de stock
- **Tienda**: Sistema de pedidos con gestión de estados y control de inventario
- **Facturación**: Sistema de emisión de facturas (módulo base)
- **Reportes**: Informes de ventas, inventario y clientes
- **Interfaz Responsive**: Compatible con dispositivos móviles

## Estructura de la Base de Datos Ampliada

### Tablas Principales
1. **users**: Usuarios del sistema
2. **roles**: Roles de usuario (administrador, operador)
3. **clients**: Clientes de la empresa
4. **suppliers**: Proveedores de productos
5. **vendors**: Vendedores del sistema
6. **products**: Catálogo de productos
7. **invoices**: Facturas emitidas
8. **invoice_details**: Detalles de cada factura
9. **orders**: Pedidos de la tienda
10. **order_details**: Detalles de cada pedido

### Relaciones
- Users N:1 Roles
- Invoices N:1 Clients
- Invoices N:1 Users
- Invoice_Details N:1 Invoices
- Invoice_Details N:1 Products
- Orders N:1 Clients
- Order_Details N:1 Orders
- Order_Details N:1 Products

## Instalación en XAMPP

### Paso 1: Configurar la Base de Datos
1. Abrir phpMyAdmin en `http://localhost/phpmyadmin`
2. Importar el archivo `schema.sql` para crear la base de datos y tablas ampliadas
3. Opcionalmente, importar `sample_data.sql` para datos de prueba completos

### Paso 2: Configurar los Archivos
1. Copiar la carpeta `inventory_web` a `C:\xampp\htdocs\`
2. Verificar que la configuración en `config.php` sea correcta:
   - Host: localhost
   - Usuario: root
   - Contraseña: (vacía por defecto en XAMPP)
   - Base de datos: inventory_system

### Paso 3: Acceder al Sistema
1. Iniciar Apache y MySQL en el panel de control de XAMPP
2. Abrir el navegador y ir a `http://localhost/inventory_web`
3. Iniciar sesión con las credenciales:
   - Usuario: `invitado`
   - Contraseña: `invitado`

## Credenciales de Acceso

### Usuario Principal
- **Usuario**: invitado
- **Contraseña**: invitado
- **Rol**: Administrador

### Usuarios de Prueba (si se importa sample_data.sql)
- **admin** / **admin123** (Administrador)
- **operador1** / **operador123** (Operador)

## Estructura de Archivos Ampliada

```
inventory_web/
├── config.php          # Configuración de base de datos
├── auth.php            # Sistema de autenticación
├── index.php           # Página de login
├── dashboard.php       # Panel de control principal (actualizado)
├── users.php           # Gestión de usuarios
├── clients.php         # Gestión de clientes (NUEVO)
├── suppliers.php       # Gestión de proveedores (NUEVO)
├── vendors.php         # Gestión de vendedores (NUEVO)
├── products.php        # Gestión de productos (MEJORADO)
├── shop.php            # Tienda y pedidos (NUEVO)
└── sample_data.sql     # Datos de prueba ampliados
```

## Módulos del Sistema

### 1. Gestión de Clientes (clients.php)
- **Funcionalidades**:
  - Agregar, editar y eliminar clientes
  - Información completa: nombre, dirección, teléfono, email
  - Validación de eliminación (no permite eliminar clientes con facturas)
  - Interfaz responsive y fácil de usar

### 2. Gestión de Proveedores (suppliers.php)
- **Funcionalidades**:
  - Registro completo de proveedores
  - Información de contacto: persona de contacto, teléfono, email, dirección
  - CRUD completo con validaciones
  - Búsqueda y filtrado

### 3. Gestión de Vendedores (vendors.php)
- **Funcionalidades**:
  - Registro de vendedores del sistema
  - Información básica: nombre, teléfono, email
  - Gestión completa con interfaz intuitiva

### 4. Gestión de Productos Mejorada (products.php)
- **Funcionalidades**:
  - CRUD completo de productos
  - Control de inventario con indicadores visuales de stock
  - Ajustes de stock con razones documentadas
  - Búsqueda de productos
  - Validación de eliminación (productos con facturas)
  - Indicadores de stock: bajo (rojo), medio (naranja), bueno (verde)

### 5. Tienda y Pedidos (shop.php)
- **Funcionalidades**:
  - Creación de pedidos con múltiples productos
  - Selección de clientes desde base de datos
  - Validación de stock en tiempo real
  - Gestión de estados: pendiente, completado, cancelado
  - Actualización automática de inventario
  - Vista detallada de pedidos
  - Cálculo automático de totales

### 6. Panel de Control Ampliado (dashboard.php)
- **Estadísticas Nuevas**:
  - Total de productos registrados
  - Total de clientes registrados
  - Total de proveedores registrados
  - Total de vendedores registrados
  - Total de facturas emitidas
  - Total de pedidos de tienda
  - Total de usuarios del sistema (solo admin)

- **Acciones Rápidas Ampliadas**:
  - Nueva factura
  - Nuevo pedido
  - Agregar producto
  - Agregar cliente
  - Gestionar proveedores
  - Gestionar vendedores
  - Agregar usuario (solo admin)

## Funcionalidades por Rol

### Administrador
- Acceso completo a todas las funciones
- Gestión de usuarios, clientes, proveedores y vendedores
- Gestión completa de productos e inventario
- Creación y gestión de pedidos
- Configuración del sistema
- Todos los reportes y estadísticas

### Operador
- Gestión de productos, clientes, proveedores y vendedores
- Creación y gestión de pedidos
- Emisión de facturas
- Consulta de reportes básicos
- Sin acceso a gestión de usuarios

## Características Técnicas

### Validaciones Implementadas
- **Stock**: Validación en tiempo real para evitar ventas sin inventario
- **Eliminaciones**: Protección de integridad referencial
- **Formularios**: Validación de campos obligatorios
- **Sesiones**: Control de acceso por roles

### Funcionalidades de Inventario
- **Indicadores Visuales**: Colores para niveles de stock
- **Ajustes de Stock**: Sistema de ajustes con razones documentadas
- **Actualización Automática**: El stock se actualiza automáticamente con pedidos

### Interfaz de Usuario
- **Responsive Design**: Compatible con móviles y tablets
- **Navegación Intuitiva**: Menús desplegables organizados
- **Feedback Visual**: Mensajes de éxito y error claros
- **Búsqueda**: Funcionalidad de búsqueda en productos

## Tecnologías Utilizadas
- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Servidor**: Apache (XAMPP)
- **Arquitectura**: MVC simplificado

## Seguridad
- Contraseñas hasheadas con MD5 (para propósitos de demostración)
- Control de sesiones PHP
- Validación de permisos por rol
- Protección contra inyección SQL con prepared statements
- Validación de datos de entrada

## Datos de Prueba Incluidos

### Clientes de Ejemplo
- Juan Pérez (Caracas)
- María González (Valencia)
- Carlos Rodríguez (Maracay)
- Ana Martínez (Centro Comercial)

### Proveedores de Ejemplo
- Tech Solutions Inc.
- Office Supplies Co.
- Global Electronics

### Vendedores de Ejemplo
- Vendedor A
- Vendedor B

### Productos de Ejemplo
- Laptop HP Pavilion
- Mouse Inalámbrico Logitech
- Teclado Mecánico
- Monitor Samsung 24"
- Impresora Canon
- Disco Duro Externo 1TB
- Webcam Logitech C920
- Auriculares Sony

## Notas de Implementación

### Nuevas Funcionalidades
1. **Sistema de Pedidos**: Completamente funcional con validación de stock
2. **Gestión de Proveedores**: Para control de la cadena de suministro
3. **Gestión de Vendedores**: Para control del equipo de ventas
4. **Mejoras en Productos**: Búsqueda, ajustes de stock, indicadores visuales

### Mejoras en la Base de Datos
- Nuevas tablas: suppliers, vendors, orders, order_details
- Datos de ejemplo completos para todas las tablas
- Relaciones bien definidas con integridad referencial

### Mejoras en la Interfaz
- Dashboard actualizado con nuevas estadísticas
- Menú de navegación reorganizado
- Acciones rápidas ampliadas
- Interfaz consistente en todos los módulos

## Instalación Paso a Paso

1. **Descargar XAMPP** y asegurarse de que Apache y MySQL estén funcionando
2. **Copiar archivos** del proyecto a `C:\xampp\htdocs\inventory_web\`
3. **Abrir phpMyAdmin** en `http://localhost/phpmyadmin`
4. **Crear base de datos** ejecutando el script `schema.sql`
5. **Importar datos de prueba** ejecutando el script `sample_data.sql`
6. **Acceder al sistema** en `http://localhost/inventory_web`
7. **Iniciar sesión** con usuario: `invitado`, contraseña: `invitado`

## Soporte y Mantenimiento

### Problemas Comunes
1. **Error de conexión**: Verificar que MySQL esté ejecutándose
2. **Página en blanco**: Revisar logs de PHP en XAMPP
3. **Datos no aparecen**: Verificar que se hayan importado los scripts SQL

### Mantenimiento Recomendado
- Backup regular de la base de datos
- Actualización periódica de XAMPP
- Monitoreo de logs de errores
- Validación de integridad de datos

Este sistema ampliado proporciona una solución completa para la gestión de inventario y facturación, con todas las funcionalidades necesarias para un negocio pequeño o mediano.

