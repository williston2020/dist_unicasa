# Guía Completa de Instalación - Sistema de Facturación e Inventario

## Requisitos del Sistema

### Software Necesario
- **XAMPP** (Apache + MySQL + PHP)
- **Navegador web** (Chrome, Firefox, Edge, Safari)
- **Sistema Operativo**: Windows, macOS o Linux

### Especificaciones Mínimas
- **RAM**: 2GB mínimo, 4GB recomendado
- **Espacio en disco**: 500MB para XAMPP + 50MB para el proyecto
- **PHP**: Versión 7.4 o superior
- **MySQL**: Versión 5.7 o superior

## Paso 1: Instalación de XAMPP

### Para Windows
1. Descargar XAMPP desde https://www.apachefriends.org/
2. Ejecutar el instalador como administrador
3. Seleccionar componentes: Apache, MySQL, PHP, phpMyAdmin
4. Instalar en la ruta por defecto: `C:\xampp\`
5. Iniciar el Panel de Control de XAMPP

### Para macOS
1. Descargar XAMPP para macOS
2. Montar el archivo .dmg y arrastrar XAMPP a Aplicaciones
3. Abrir XAMPP desde Aplicaciones
4. Dar permisos de seguridad si es necesario

### Para Linux
```bash
# Descargar XAMPP
wget https://www.apachefriends.org/xampp-files/8.2.4/xampp-linux-x64-8.2.4-0-installer.run

# Dar permisos de ejecución
chmod +x xampp-linux-x64-8.2.4-0-installer.run

# Ejecutar instalador
sudo ./xampp-linux-x64-8.2.4-0-installer.run
```

## Paso 2: Configuración de XAMPP

### Iniciar Servicios
1. Abrir el Panel de Control de XAMPP
2. Hacer clic en "Start" para Apache
3. Hacer clic en "Start" para MySQL
4. Verificar que ambos servicios muestren estado "Running" (verde)

### Verificar Instalación
1. Abrir navegador web
2. Ir a `http://localhost`
3. Debe aparecer la página de bienvenida de XAMPP
4. Ir a `http://localhost/phpmyadmin`
5. Debe aparecer la interfaz de phpMyAdmin

## Paso 3: Instalación del Sistema

### Copiar Archivos del Proyecto
1. **Windows**: Copiar la carpeta `inventory_web` a `C:\xampp\htdocs\`
2. **macOS**: Copiar la carpeta `inventory_web` a `/Applications/XAMPP/htdocs/`
3. **Linux**: Copiar la carpeta `inventory_web` a `/opt/lampp/htdocs/`

### Estructura Final
```
htdocs/
└── inventory_web/
    ├── config.php
    ├── auth.php
    ├── index.php
    ├── dashboard.php
    ├── users.php
    ├── clients.php
    ├── suppliers.php
    ├── vendors.php
    ├── products.php
    └── shop.php
```

## Paso 4: Configuración de la Base de Datos

### Crear Base de Datos
1. Abrir phpMyAdmin en `http://localhost/phpmyadmin`
2. Hacer clic en "Nueva" en el panel izquierdo
3. Nombre de la base de datos: `inventory_system`
4. Cotejamiento: `utf8_general_ci`
5. Hacer clic en "Crear"

### Importar Estructura de Tablas
1. Seleccionar la base de datos `inventory_system`
2. Hacer clic en la pestaña "Importar"
3. Hacer clic en "Seleccionar archivo"
4. Seleccionar el archivo `schema.sql`
5. Hacer clic en "Continuar"
6. Verificar que aparezca el mensaje "Importación finalizada correctamente"

### Importar Datos de Prueba (Opcional)
1. En la misma base de datos, ir a "Importar"
2. Seleccionar el archivo `sample_data.sql`
3. Hacer clic en "Continuar"
4. Verificar la importación exitosa

### Verificar Tablas Creadas
Después de la importación, deberían existir las siguientes tablas:
- `roles`
- `users`
- `clients`
- `suppliers`
- `vendors`
- `products`
- `invoices`
- `invoice_details`
- `orders`
- `order_details`

## Paso 5: Configuración del Sistema

### Verificar Configuración de Base de Datos
Abrir el archivo `config.php` y verificar:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'inventory_system');
```

### Configurar Permisos (Solo Linux/macOS)
```bash
# Dar permisos de escritura
sudo chmod -R 755 /opt/lampp/htdocs/inventory_web/
sudo chown -R www-data:www-data /opt/lampp/htdocs/inventory_web/
```

## Paso 6: Primer Acceso al Sistema

### Acceder al Sistema
1. Abrir navegador web
2. Ir a `http://localhost/inventory_web`
3. Debe aparecer la página de login

### Credenciales de Acceso
- **Usuario**: `invitado`
- **Contraseña**: `invitado`
- **Rol**: Administrador

### Verificar Funcionalidad
1. Iniciar sesión con las credenciales
2. Verificar que aparezca el dashboard
3. Probar navegación a diferentes módulos:
   - Clientes
   - Proveedores
   - Vendedores
   - Productos
   - Tienda

## Paso 7: Configuración Adicional (Opcional)

### Cambiar Puerto de Apache (Si hay conflictos)
1. En el Panel de XAMPP, hacer clic en "Config" junto a Apache
2. Seleccionar "httpd.conf"
3. Buscar la línea `Listen 80`
4. Cambiar a `Listen 8080` (o cualquier puerto libre)
5. Buscar `ServerName localhost:80`
6. Cambiar a `ServerName localhost:8080`
7. Guardar y reiniciar Apache
8. Acceder al sistema en `http://localhost:8080/inventory_web`

### Configurar MySQL (Si hay problemas de conexión)
1. En el Panel de XAMPP, hacer clic en "Config" junto a MySQL
2. Seleccionar "my.ini"
3. Verificar que el puerto sea 3306
4. Si es necesario, cambiar el puerto y actualizar `config.php`

## Solución de Problemas Comunes

### Error: "No se puede conectar a la base de datos"
**Solución**:
1. Verificar que MySQL esté ejecutándose en XAMPP
2. Comprobar credenciales en `config.php`
3. Verificar que la base de datos `inventory_system` exista

### Error: "Página en blanco"
**Solución**:
1. Verificar que Apache esté ejecutándose
2. Revisar logs de error en XAMPP
3. Verificar permisos de archivos
4. Comprobar sintaxis PHP

### Error: "Access denied for user 'root'"
**Solución**:
1. En phpMyAdmin, ir a "Cuentas de usuario"
2. Editar usuario 'root'
3. Establecer contraseña si es necesario
4. Actualizar `config.php` con la nueva contraseña

### Error: "Table doesn't exist"
**Solución**:
1. Verificar que se haya importado `schema.sql` correctamente
2. Comprobar que todas las tablas estén presentes en phpMyAdmin
3. Re-importar el archivo si es necesario

### Problemas de Permisos (Linux/macOS)
**Solución**:
```bash
# Cambiar propietario
sudo chown -R $(whoami) /opt/lampp/htdocs/inventory_web/

# Dar permisos de ejecución
sudo chmod -R 755 /opt/lampp/htdocs/inventory_web/
```

## Verificación Final

### Lista de Verificación
- [ ] XAMPP instalado y funcionando
- [ ] Apache ejecutándose (puerto 80 o configurado)
- [ ] MySQL ejecutándose (puerto 3306 o configurado)
- [ ] Base de datos `inventory_system` creada
- [ ] Tablas importadas correctamente
- [ ] Archivos del proyecto copiados a htdocs
- [ ] Acceso exitoso a `http://localhost/inventory_web`
- [ ] Login exitoso con credenciales de prueba
- [ ] Dashboard carga correctamente
- [ ] Módulos principales accesibles

### Datos de Prueba Disponibles
Si se importó `sample_data.sql`:
- **Usuarios**: admin/admin123, operador1/operador123
- **Clientes**: 4 clientes de ejemplo
- **Proveedores**: 3 proveedores de ejemplo
- **Vendedores**: 2 vendedores de ejemplo
- **Productos**: 8 productos con stock
- **Facturas**: 4 facturas de ejemplo
- **Pedidos**: 3 pedidos de ejemplo

## Mantenimiento y Backup

### Backup de Base de Datos
1. En phpMyAdmin, seleccionar `inventory_system`
2. Ir a "Exportar"
3. Seleccionar "Método personalizado"
4. Formato: SQL
5. Hacer clic en "Continuar"
6. Guardar el archivo .sql

### Backup de Archivos
Copiar toda la carpeta `inventory_web` a una ubicación segura.

### Actualizaciones
Para actualizar el sistema:
1. Hacer backup de datos y archivos
2. Reemplazar archivos del proyecto
3. Ejecutar scripts de actualización de base de datos si los hay
4. Verificar funcionamiento

## Soporte Técnico

### Información del Sistema
Para solicitar soporte, proporcionar:
- Versión de XAMPP
- Sistema operativo
- Versión de PHP (`http://localhost/dashboard.php?phpinfo=1`)
- Mensajes de error específicos
- Pasos para reproducir el problema

### Logs de Error
**Windows**: `C:\xampp\apache\logs\error.log`
**macOS/Linux**: `/opt/lampp/logs/error_log`

### Contacto
Para soporte adicional, consultar la documentación del proyecto o contactar al desarrollador con la información del sistema y descripción detallada del problema.

¡El sistema está listo para usar! Disfrute de todas las funcionalidades del Sistema de Facturación e Inventario.

