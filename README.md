# 🛒 Sistema de Ventas - Point of Sale (POS)

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)
[![Version](https://img.shields.io/badge/Version-1.0-blue?style=flat-square)](https://github.com/usuario/ventas-app)

Sistema de ventas completo y moderno desarrollado con tecnologías web robustas, diseñado para pequeñas y medianas empresas que buscan digitalizar sus operaciones comerciales.

> **Basado en el trabajo original de Carlos Alfaro** - Sistema mejorado con scripts de migración automática, documentación detallada y características adicionales.

## 📋 Descripción

Este **Sistema de Punto de Venta (POS)** es una aplicación web completa que permite gestionar todos los aspectos fundamentales de un negocio:

### ✨ Características Principales

- 🏪 **Gestión de Ventas** - Procesamiento completo de transacciones
- 📦 **Inventario de Productos** - Control detallado de stock y categorías
- 👥 **Gestión de Clientes** - Base de datos completa de clientes
- 👨‍💼 **Administración de Usuarios** - Control de acceso y permisos
- 💰 **Control de Cajas** - Manejo de múltiples puntos de venta
- 🏢 **Configuración Empresarial** - Personalización completa
- 📊 **Reportes** - Generación de facturas y tickets
- 🔍 **Búsqueda Avanzada** - Localización rápida de productos y clientes

### 🎯 Casos de Uso

- **Tiendas de retail** - Venta directa al consumidor
- **Restaurantes** - Gestión de pedidos y facturación
- **Farmacias** - Control de medicamentos e inventario
- **Librerías** - Manejo de catálogos extensos
- **Talleres** - Facturación de servicios y repuestos

## 🏗️ Arquitectura Técnica

### Stack Tecnológico

| Componente | Tecnología | Versión | Propósito |
|------------|------------|---------|-----------|
| **Backend** | PHP | 7.4+ | Lógica de servidor y APIs |
| **Base de Datos** | MySQL/MariaDB | 5.7+ | Almacenamiento de datos |
| **Frontend** | HTML5/CSS3/JS | ES6+ | Interfaz de usuario |
| **Framework CSS** | Bulma | 0.9+ | Diseño responsivo |
| **AJAX** | Vanilla JS | - | Comunicación asíncrona |
| **PDF** | FPDF | - | Generación de reportes |

### Patrón de Arquitectura

```sh
📁 Sistema MVC (Model-View-Controller)
├── 🎮 Controllers/     # Lógica de control
├── 📊 Models/          # Acceso a datos
├── 🎨 Views/           # Interfaz de usuario
├── 🔧 Config/          # Configuración
└── 📄 PDF/            # Generación de documentos
```

### Características de Seguridad

- ✅ **Sanitización de entradas** - Prevención de inyecciones SQL
- ✅ **Validación de sesiones** - Control de acceso seguro
- ✅ **Encriptación de contraseñas** - Hash seguro de credenciales
- ✅ **Protección CSRF** - Prevención de ataques cross-site
- ✅ **Configuración segura** - Variables de entorno protegidas

## 🚀 Instalación Rápida

### Método 1: Migración Automática (Recomendado)

```bash
# 1. Clonar o descargar el proyecto
git clone https://github.com/usuario/ventas-app.git
cd ventas-app

# 2. Configurar base de datos
cp config/env.template.php config/env.php
# Editar config/env.php con sus datos de MySQL

# 3. Ejecutar migración automática
php migrate.php
```

### Método 2: Instalación Web

```bash
# 1. Subir archivos al servidor web
# 2. Configurar config/env.php
# 3. Acceder a: http://su-servidor/ventas-app/migrate-web.php
```

### Credenciales por Defecto

- **Usuario:** `Administrador`
- **Contraseña:** `Administrador`

> ⚠️ **Importante:** Cambiar credenciales después del primer acceso

## 📚 Documentación

### Guías Detalladas

| Documento | Descripción | Enlace |
|-----------|-------------|--------|
| 📋 **Guía de Instalación** | Proceso completo paso a paso | [`docs/INSTALLATION.md`](docs/INSTALLATION.md) |
| 🔄 **Guía de Migración** | Scripts automáticos de base de datos | [`docs/MIGRATION.md`](docs/MIGRATION.md) |

### Videos Tutorial

- 🎥 **Instalación Completa:** [Ver en YouTube](https://youtu.be/y2HTHzBaTQE)

## 🖥️ Capturas de Pantalla

### Dashboard Principal

Panel de control con métricas en tiempo real

### Punto de Venta

Interfaz intuitiva para procesamiento de ventas

### Gestión de Inventario

Control completo de productos y categorías

## 📦 Estructura del Proyecto

```sh
ventas-app/
├── 📁 app/
│   ├── 🎮 controllers/     # Controladores MVC
│   ├── 📊 models/          # Modelos de datos
│   ├── 🎨 views/           # Vistas y plantillas
│   ├── 🔧 ajax/            # Endpoints AJAX
│   └── 📄 pdf/             # Generación de PDFs
├── ⚙️ config/              # Configuración del sistema
├── 🗃️ DB/                  # Scripts de base de datos
├── 📋 docs/                # Documentación del proyecto
├── 🚀 migrate.php          # Script de migración (CLI)
├── 🌐 migrate-web.php      # Script de migración (Web)
├── 🔗 index.php            # Punto de entrada
└── 📖 README.md            # Este archivo
```

## 🔧 Configuración

### Variables de Entorno

```php
// config/env.php
const DB_SERVER = 'localhost';     // Servidor MySQL
const DB_NAME = 'ventas';          // Nombre de BD
const DB_USER = 'usuario';         // Usuario MySQL
const DB_PASS = 'contraseña';      // Contraseña MySQL
```

### Configuración de Aplicación

```php
// config/app.php
const APP_NAME = "Tu Empresa";                    // Nombre de empresa
const APP_URL = "http://localhost/ventas-app/";   // URL de instalación
const MONEDA_SIMBOLO = "$";                       // Símbolo de moneda
const MONEDA_NOMBRE = "USD";                      // Código de moneda
```

## 🛠️ Desarrollo

### Requisitos de Desarrollo

- **PHP 7.4+** con extensiones: `pdo`, `pdo_mysql`, `gd`, `mbstring`
- **MySQL/MariaDB 5.7+**
- **Servidor Web** (Apache/Nginx)
- **Composer** (opcional, para dependencias futuras)

### Entorno de Desarrollo

```bash
# Servidor de desarrollo PHP
php -S localhost:8000

# O usar XAMPP/WAMP/LAMP
# Colocar en htdocs/ o www/
```

### Estructura de Base de Datos

| Tabla | Descripción |
|-------|-------------|
| `usuario` | Usuarios del sistema |
| `cliente` | Base de datos de clientes |
| `producto` | Inventario de productos |
| `categoria` | Categorías de productos |
| `venta` | Registro de transacciones |
| `venta_detalle` | Detalles de cada venta |
| `caja` | Configuración de cajas |
| `empresa` | Datos de la empresa |

## 🤝 Contribución

### Cómo Contribuir

1. **Fork** el repositorio
2. **Crear** una rama para su característica (`git checkout -b feature/nueva-caracteristica`)
3. **Commit** sus cambios (`git commit -m 'Agregar nueva característica'`)
4. **Push** a la rama (`git push origin feature/nueva-caracteristica`)
5. **Crear** un Pull Request

### Estándares de Código

- **PSR-12** para PHP
- **Comentarios** en español
- **Variables** descriptivas
- **Funciones** pequeñas y específicas

## 📄 Licencia

Este proyecto está licenciado bajo la **Licencia MIT** - vea el archivo [LICENSE](LICENSE) para más detalles.

## 🆘 Soporte

<!-- ### Reportar Problemas -->

<!-- - 🐛 **Issues:** [GitHub Issues](https://github.com/usuario/ventas-app/issues) -->
<!-- - 📧 **Email:** soporte@ejemplo.com -->

### FAQ

**P: ¿Funciona en hosting compartido?**
R: Sí, compatible con la mayoría de hostings compartidos con PHP 7.4+

**P: ¿Se puede personalizar?**
R: Completamente personalizable, código abierto y bien documentado

**P: ¿Incluye multi-idioma?**
R: Actualmente en español, fácil de traducir

## 🔮 Roadmap

### Versión 1.1 (Próximamente)

- [ ] 🌐 Soporte multi-idioma (inglés/español)
- [ ] 📱 Aplicación móvil (PWA)
- [ ] 🔔 Notificaciones en tiempo real
- [ ] 📈 Dashboard de analíticas avanzado

### Versión 1.2 (Futuro)

- [ ] 🛒 E-commerce integrado
- [ ] 📋 API REST completa
- [ ] 🔌 Sistema de plugins
- [ ] ☁️ Sincronización en la nube

## 👨‍💻 Créditos

### Creador Original

**Carlos Alfaro** - Desarrollador principal y creador del sistema base

### Desarrollo y Contribuciones

Desarrollado con ❤️ por la comunidad de desarrolladores PHP.

**Tecnologías utilizadas:**

- [PHP](https://php.net/) - Lenguaje de programación
- [MySQL](https://mysql.com/) - Base de datos
- [Bulma](https://bulma.io/) - Framework CSS
- [FPDF](http://www.fpdf.org/) - Generación de PDFs
- [SweetAlert2](https://sweetalert2.github.io/) - Alertas modernas

### Agradecimientos

- A Carlos Alfaro por crear y compartir este excelente sistema de ventas
- A la comunidad PHP por las herramientas y librerías utilizadas
- A todos los contribuidores que han mejorado el proyecto
