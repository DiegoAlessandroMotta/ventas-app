<?php

/**
 * Configuración de Variables de Entorno para la Aplicación de Ventas
 * 
 * Este archivo contiene las constantes de configuración necesarias para
 * conectar la aplicación con la base de datos MySQL/MariaDB.
 * 
 * Instrucciones:
 * 1. Copia este archivo como 'env.php' en el mismo directorio
 * 2. Completa los valores según tu configuración de base de datos
 * 3. Asegúrate de que el archivo 'env.php' no se incluya en el control de versiones
 */

// Servidor de base de datos (hostname o dirección IP)
// Ejemplos: 'localhost', '127.0.0.1', 'mysql.ejemplo.com'
const DB_SERVER = '127.0.0.1';

// Nombre de la base de datos que contiene las tablas de la aplicación
const DB_NAME = 'ventas_app_db';

// Usuario de la base de datos con permisos de lectura y escritura
const DB_USER = 'ventas_app_user';

// Clave del usuario de la base de datos
const DB_PASS = '';
