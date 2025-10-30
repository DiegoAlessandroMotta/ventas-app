# 📊 Migración de Base de Datos - Sistema de Ventas

Este directorio contiene los scripts necesarios para realizar la migración inicial de la base de datos del sistema de ventas.

## 📋 Archivos de Migración

### 1. `migrate.php` - Migración por Línea de Comandos

Script principal para ejecutar la migración desde terminal/consola.

**Características:**

- ✅ Interfaz colorida en terminal
- ✅ Verificación completa de requisitos
- ✅ Manejo robusto de errores
- ✅ Progreso detallado en tiempo real
- ✅ Verificación post-migración

### 2. `migrate-web.php` - Migración Web

Script alternativo para ejecutar la migración desde el navegador web.

**Características:**

- 🌐 Interfaz web amigable
- 📱 Diseño responsivo
- 🎨 Feedback visual claro
- 🔒 Protección de seguridad básica

## 🚀 Métodos de Instalación

### Método 1: Línea de Comandos (Recomendado)

1. **Configurar Variables de Entorno:**

   ```bash
   cd /ruta/a/ventas-app
   cp config/env.template.php config/env.php
   # Editar config/env.php con los datos de tu base de datos
   ```

2. **Ejecutar Migración:**

   ```bash
   php migrate.php
   ```

3. **Verificar Resultado:**
   El script mostrará un resumen completo del proceso y confirmará si la migración fue exitosa.

### Método 2: Navegador Web

1. **Configurar Variables de Entorno:**
   - Copiar `config/env.template.php` a `config/env.php`
   - Editar `config/env.php` con los datos de la base de datos

2. **Acceder al Script Web:**

   ```sh
   http://tu-servidor/ventas-app/migrate-web.php
   ```

3. **Seguir Instrucciones en Pantalla:**
   - El script guiará el proceso automáticamente
   - Mostrará el progreso en tiempo real

4. **⚠️ IMPORTANTE:** Eliminar `migrate-web.php` después de la migración por seguridad.

## 📁 Estructura de Base de Datos

La migración creará las siguientes tablas:

### Tablas Principales

- **`caja`** - Gestión de cajas registradoras
- **`categoria`** - Categorías de productos
- **`cliente`** - Información de clientes
- **`empresa`** - Datos de la empresa
- **`producto`** - Catálogo de productos
- **`usuario`** - Usuarios del sistema
- **`venta`** - Registro de ventas
- **`venta_detalle`** - Detalles de cada venta

### Datos Iniciales

- Usuario administrador por defecto
- Cliente "Público General"
- Caja principal configurada

## 🔧 Configuración Requerida

### Variables de Entorno (`config/env.php`)

```php
<?php
const DB_SERVER = 'localhost';           // Servidor MySQL
const DB_NAME = 'ventas';               // Nombre de la base de datos
const DB_USER = 'usuario_mysql';        // Usuario MySQL
const DB_PASS = 'contraseña_mysql';     // Contraseña MySQL
```

### Requisitos del Servidor

- **PHP:** 7.4 o superior
- **MySQL/MariaDB:** 5.7 o superior
- **Extensiones PHP:** PDO, pdo_mysql
- **Permisos:** Crear bases de datos y tablas

## 🔐 Credenciales por Defecto

Después de la migración, podrás acceder al sistema con:

- **Usuario:** `Administrador`
- **Contraseña:** `Administrador`

> ⚠️ **IMPORTANTE:** Cambia estas credenciales inmediatamente después del primer acceso.

## 🛠️ Solución de Problemas

### Error: "Archivo env.php no encontrado"

```bash
# Solución:
cp config/env.template.php config/env.php
# Luego editar config/env.php con tus datos
```

### Error: "Conexión a MySQL fallida"

- Verificar que MySQL esté ejecutándose
- Confirmar credenciales en `config/env.php`
- Verificar permisos del usuario MySQL

### Error: "Permisos insuficientes"

```sql
-- Otorgar permisos necesarios:
GRANT CREATE, DROP, ALTER, INSERT, UPDATE, DELETE, SELECT ON *.* TO 'usuario'@'localhost';
FLUSH PRIVILEGES;
```

### Error: "Tablas ya existen"

- La migración detecta tablas existentes y las omite automáticamente
- Si necesitas recrear la base de datos:

  ```sql
  DROP DATABASE ventas;
  -- Luego ejecutar migración nuevamente
  ```

## 📊 Verificación Post-Migración

Después de ejecutar la migración, verifica:

1. **Tablas Creadas:**

   ```sql
   USE ventas;
   SHOW TABLES;
   ```

2. **Usuario Administrador:**

   ```sql
   SELECT * FROM usuario WHERE usuario_usuario = 'Administrador';
   ```

3. **Datos Iniciales:**

   ```sql
   SELECT COUNT(*) as total_tablas FROM information_schema.tables 
   WHERE table_schema = 'ventas';
   ```

## 🔄 Re-ejecutar Migración

Si necesitas ejecutar la migración nuevamente:

1. **Borrar base de datos existente:**

   ```sql
   DROP DATABASE IF EXISTS ventas;
   ```

2. **Ejecutar migración:**

   ```bash
   php migrate.php
   ```

## 📝 Logs y Debugging

### Habilitar Logging Detallado

Para debugging avanzado, puedes modificar el script para incluir más detalles:

```php
// En migrate.php, agregar al inicio:
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/migration.log');
```

## 🆘 Soporte

Si encuentras problemas durante la migración:

1. Verificar requisitos del sistema
2. Revisar permisos de base de datos
3. Consultar logs de error de MySQL
4. Verificar configuración de PHP

---

**💡 Tip:** Siempre realiza un backup de tu base de datos antes de ejecutar migraciones en producción.
