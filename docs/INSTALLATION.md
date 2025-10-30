# Guía de Instalación - Sistema de Ventas

## Español

### Requisitos Previos

- Servidor web (Apache/Nginx) con PHP 7.4 o superior
- MySQL/MariaDB 5.7 o superior
- phpMyAdmin o cliente MySQL para gestión de base de datos

### Proceso de Instalación

#### 1. Configuración del Servidor

1. Copie o mueva la carpeta del proyecto a su servidor web
   - **Local**: `C:\xampp\htdocs\ventas-app\` o `/var/www/html/ventas-app/`
   - **Remoto**: Suba los archivos al directorio público de su hosting

#### 2. 🗃️ Configuración de Base de Datos

##### Opción A: Migración Automática (Recomendado)

1. Configure primero las variables de entorno (ver paso 3.1)
2. Ejecute la migración automática:
   - **Terminal/Consola**: `php migrate.php`
   - **Navegador Web**: Acceda a `http://su-servidor/ventas-app/migrate-web.php`

##### Opción B: Importación Manual

1. Acceda a phpMyAdmin o su gestor de MySQL preferido
2. Cree una nueva base de datos con el nombre de su elección
3. Seleccione la base de datos creada
4. Importe el archivo SQL ubicado en: `DB/ventas.sql`

> 💡 **Recomendación**: Use la migración automática para una instalación más rápida y confiable

#### 3. Configuración de Archivos

##### 3.1 Configurar Variables de Entorno

1. Vaya a la carpeta `config/`
2. Copie el archivo `env.template.php` y renómbrelo a `env.php`
3. Edite `env.php` con los datos de su base de datos:

   ```php
   const DB_SERVER = 'localhost';        // Servidor de BD
   const DB_NAME = 'nombre_de_su_bd';    // Nombre de la BD creada
   const DB_USER = 'usuario_mysql';      // Usuario de MySQL
   const DB_PASS = 'contraseña_mysql';   // Contraseña de MySQL
   ```

##### 3.2 Configurar Aplicación

1. Edite el archivo `config/app.php`:

   ```php
   APP_NAME = "Nombre de su Empresa";
   APP_URL = "http://localhost/ventas-app/";  // URL completa de su instalación
   ```

#### 4. Acceso al Sistema

- **Usuario por defecto**: `Administrador`
- **Contraseña por defecto**: `Administrador`

> **Importante**: Cambie las credenciales por defecto después del primer acceso

#### 5. Verificación de Instalación

1. Acceda a la URL configurada en su navegador
2. Debería ver la pantalla de login
3. Ingrese con las credenciales por defecto
4. Si accede correctamente, la instalación fue exitosa

---

## English

### Prerequisites

- Web server (Apache/Nginx) with PHP 7.4 or higher
- MySQL/MariaDB 5.7 or higher
- phpMyAdmin or MySQL client for database management

### Installation Process

#### 1. Server Setup

1. Copy or move the project folder to your web server
   - **Local**: `C:\xampp\htdocs\ventas-app\` or `/var/www/html/ventas-app/`
   - **Remote**: Upload files to your hosting's public directory

#### 2. Database Configuration

1. Access phpMyAdmin or your preferred MySQL manager
2. Create a new database with your preferred name
3. Select the created database
4. Import the SQL file located at: `DB/ventas.sql`

#### 3. File Configuration

##### 3.1 Configure Environment Variables

1. Navigate to the `config/` folder
2. Copy the `env.template.php` file and rename it to `env.php`
3. Edit `env.php` with your database information:

   ```php
   const DB_SERVER = 'localhost';        // Database server
   const DB_NAME = 'your_database_name'; // Created database name
   const DB_USER = 'mysql_user';         // MySQL username
   const DB_PASS = 'mysql_password';     // MySQL password
   ```

##### 3.2 Configure Application

1. Edit the `config/app.php` file:

   ```php
   APP_NAME = "Your Company Name";
   APP_URL = "http://localhost/ventas-app/";  // Full URL of your installation
   ```

#### 4. System Access

- **Default user**: `Administrador`
- **Default password**: `Administrador`

> **Important**: Change default credentials after first login

#### 5. Installation Verification

1. Access the configured URL in your browser
2. You should see the login screen
3. Log in with the default credentials
4. If you access successfully, the installation was completed

---

## Soporte / Support

Si encuentra algún problema durante la instalación, verifique:

- Los permisos de escritura en las carpetas del proyecto
- La configuración de PHP (extensiones MySQL habilitadas)
- Los datos de conexión a la base de datos

If you encounter any issues during installation, check:

- Write permissions on project folders
- PHP configuration (MySQL extensions enabled)  
- Database connection data
