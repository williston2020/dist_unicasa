# Sistema de Facturación e Inventario

## Descripción
Sistema web completo para la gestión de facturación e inventario desarrollado en PHP y MySQL, diseñado para funcionar con XAMPP.

## Características Principales

### Autenticación y Roles
- **Usuario Invitado**: `invitado` / `invitado` (rol administrador)
- **Roles disponibles**: Administrador y Operador
- **Control de acceso**: Diferentes permisos según el rol del usuario

### Funcionalidades
- **Panel de Control**: Dashboard con estadísticas y accesos rápidos
- **Gestión de Usuarios**: CRUD completo (solo administradores)
- **Gestión de Productos**: Catálogo de productos con control de inventario
- **Gestión de Clientes**: Base de datos de clientes
- **Facturación**: Sistema de emisión de facturas
- **Reportes**: Informes de ventas, inventario y clientes
- **Interfaz Responsive**: Compatible con dispositivos móviles

## Estructura de la Base de Datos

### Tablas Principales
1. **users**: Usuarios del sistema
2. **roles**: Roles de usuario (administrador, operador)
3. **clients**: Clientes de la empresa
4. **products**: Catálogo de productos
5. **invoices**: Facturas emitidas
6. **invoice_details**: Detalles de cada factura

### Relaciones
- Users N:1 Roles
- Invoices N:1 Clients
- Invoices N:1 Users
- Invoice_Details N:1 Invoices
- Invoice_Details N:1 Products

## Instalación en XAMPP

### Paso 1: Configurar la Base de Datos
1. Abrir phpMyAdmin en `http://localhost/phpmyadmin`
2. Importar el archivo `schema.sql` para crear la base de datos y tablas
3. Opcionalmente, importar `sample_data.sql` para datos de prueba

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

## Estructura de Archivos

```
inventory_web/
├── config.php          # Configuración de base de datos
├── auth.php            # Sistema de autenticación
├── index.php           # Página de login
├── dashboard.php       # Panel de control principal
├── users.php           # Gestión de usuarios
└── [otros archivos]    # Módulos adicionales
```

## Funcionalidades por Rol

### Administrador
- Acceso completo a todas las funciones
- Gestión de usuarios
- Configuración del sistema
- Todos los reportes y estadísticas

### Operador
- Gestión de productos y clientes
- Emisión de facturas
- Consulta de reportes básicos
- Sin acceso a gestión de usuarios

## Tecnologías Utilizadas
- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Servidor**: Apache (XAMPP)

## Seguridad
- Contraseñas hasheadas con MD5 (para propósitos de demostración)
- Control de sesiones PHP
- Validación de permisos por rol
- Protección contra inyección SQL con prepared statements

## Notas Importantes
- Este sistema está diseñado para propósitos educativos y de demostración
- En un entorno de producción, se recomienda usar algoritmos de hash más seguros como bcrypt
- Asegúrese de configurar correctamente los permisos de archivos y directorios
- Mantenga actualizado XAMPP y PHP para mayor seguridad

## Soporte
Para cualquier consulta o problema con la instalación, verifique:
1. Que Apache y MySQL estén ejecutándose en XAMPP
2. Que la base de datos haya sido creada correctamente
3. Que los archivos estén en la ubicación correcta
4. Que las credenciales de base de datos sean correctas

