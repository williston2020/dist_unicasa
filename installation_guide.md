# Guía de Instalación del Sistema de Facturación e Inventario

Esta guía detalla los pasos para instalar y configurar el sistema en un entorno Linux (Ubuntu).

## Requisitos Previos

*   Servidor web Apache
*   PHP (versión 7.4 o superior) con extensiones `php-mysql`
*   Servidor de base de datos MySQL (versión 8.0 o superior)
*   Acceso a la terminal con privilegios de superusuario (sudo)

## Pasos de Instalación

1.  **Descargar los Archivos del Sistema:**
    Descarga el archivo `system_files.zip` que contiene todos los archivos del sistema.

2.  **Descomprimir los Archivos:**
    Mueve el archivo `system_files.zip` a tu directorio de trabajo preferido (por ejemplo, `/home/tu_usuario/`).
    Abre una terminal y ejecuta el siguiente comando para descomprimirlo:
    ```bash
    unzip system_files.zip -d /var/www/html/
    ```
    *Nota: Si no tienes `unzip` instalado, puedes instalarlo con `sudo apt-get install unzip`.*

3.  **Instalar Apache, PHP y MySQL:**
    Si aún no los tienes instalados, ejecuta los siguientes comandos en la terminal:
    ```bash
    sudo apt-get update
    sudo apt-get install -y apache2 php libapache2-mod-php php-mysql mysql-server
    ```

4.  **Configurar MySQL:**
    Por defecto, el usuario `root` de MySQL no tiene contraseña. Para este sistema, se asume que el usuario `root` no tiene contraseña. Si tu instalación de MySQL requiere contraseña para `root`, deberás modificar el archivo `config.php` para incluir la contraseña, o configurar MySQL para permitir el acceso de `root` sin contraseña (solo para entornos de desarrollo):
    ```bash
    sudo mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY ''; FLUSH PRIVILEGES;"
    ```
    Asegúrate de que el servicio MySQL esté corriendo:
    ```bash
    sudo service mysql start
    ```

5.  **Crear la Base de Datos:**
    Crea la base de datos `inventory_system` en MySQL:
    ```bash
    sudo mysql -u root -e "CREATE DATABASE IF NOT EXISTS inventory_system;"
    ```

6.  **Importar el Esquema y los Datos de Ejemplo:**
    Importa el esquema de la base de datos y los datos de ejemplo desde los archivos SQL proporcionados:
    ```bash
    sudo mysql -u root inventory_system < /var/www/html/schema.sql
    sudo mysql -u root inventory_system < /var/www/html/sample_data.sql
    ```

7.  **Configurar Permisos del Servidor Web:**
    Asegúrate de que Apache tenga los permisos adecuados para leer los archivos:
    ```bash
    sudo chown -R www-data:www-data /var/www/html/
    sudo chmod -R 755 /var/www/html/
    ```

8.  **Reiniciar Apache:**
    Reinicia el servicio Apache para aplicar los cambios:
    ```bash
    sudo service apache2 restart
    ```

9.  **Acceder al Sistema:**
    Abre tu navegador web y navega a `http://localhost/` o a la dirección IP de tu servidor.
    
    **Credenciales de Acceso (por defecto):**
    *   **Usuario:** `admin`
    *   **Contraseña:** `admin123`

## Solución de Problemas Comunes

*   **Página en blanco o errores PHP:** Verifica los logs de error de Apache (`/var/log/apache2/error.log`) y los logs de PHP.
*   **Error de conexión a la base de datos:** Asegúrate de que MySQL esté corriendo y que las credenciales en `config.php` sean correctas.
*   **Error 404:** Verifica que los archivos estén en el directorio `/var/www/html/` y que los permisos sean correctos.

