<?php

/**
 * Script de Migración Inicial - Sistema de Ventas
 * 
 * Este script ejecuta la migración inicial de la base de datos
 * leyendo y ejecutando el archivo SQL de la estructura inicial.
 * 
 * Uso: php migrate.php
 * 
 * @author Sistema de Ventas
 * @version 1.0
 */

class Colors
{
	const SUCCESS = "\033[32m";  // Verde
	const ERROR = "\033[31m";    // Rojo
	const WARNING = "\033[33m";  // Amarillo
	const INFO = "\033[36m";     // Cian
	const RESET = "\033[0m";     // Reset
	const BOLD = "\033[1m";      // Negrita
}

function showMessage($message, $type = 'info')
{
	$color = Colors::INFO;
	$prefix = '[INFO]';

	switch ($type) {
		case 'success':
			$color = Colors::SUCCESS;
			$prefix = '[✓]';
			break;
		case 'error':
			$color = Colors::ERROR;
			$prefix = '[✗]';
			break;
		case 'warning':
			$color = Colors::WARNING;
			$prefix = '[!]';
			break;
	}

	echo $color . $prefix . " " . $message . Colors::RESET . "\n";
}

function showBanner()
{
	echo Colors::BOLD . Colors::INFO . "\n";
	echo "╔══════════════════════════════════════════════════════════════╗\n";
	echo "║                 MIGRACIÓN INICIAL - SISTEMA VENTAS          ║\n";
	echo "║                        Base de Datos v1.0                   ║\n";
	echo "╚══════════════════════════════════════════════════════════════╝\n";
	echo Colors::RESET . "\n";
}

function runMigration()
{
	try {
		showBanner();
		showMessage("Iniciando proceso de migración...", 'info');

		$envFile = __DIR__ . '/../config/env.php';
		if (!file_exists($envFile)) {
			throw new Exception("Archivo de configuración env.php no encontrado. Por favor configure la base de datos primero.");
		}

		showMessage("Cargando configuración de base de datos...", 'info');
		require_once $envFile;

		if (!defined('DB_SERVER') || !defined('DB_NAME') || !defined('DB_USER') || !defined('DB_PASS')) {
			throw new Exception("Configuración de base de datos incompleta en env.php");
		}

		$sqlFile = __DIR__ . '/../DB/ventas.sql';
		if (!file_exists($sqlFile)) {
			throw new Exception("Archivo de migración SQL no encontrado: " . $sqlFile);
		}

		showMessage("Archivo SQL encontrado: " . basename($sqlFile), 'success');

		showMessage("Leyendo estructura de base de datos...", 'info');
		$sqlContent = file_get_contents($sqlFile);

		if ($sqlContent === false) {
			throw new Exception("No se pudo leer el archivo SQL");
		}

		$sqlContent = prepareSqlContent($sqlContent);

		showMessage("Conectando al servidor MySQL...", 'info');
		$dsn = "mysql:host=" . DB_SERVER . ";charset=utf8mb4";
		$options = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
		];

		$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
		showMessage("Conexión establecida correctamente", 'success');

		showMessage("Creando base de datos '" . DB_NAME . "' si no existe...", 'info');
		$pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

		$pdo->exec("USE `" . DB_NAME . "`");
		showMessage("Base de datos '" . DB_NAME . "' seleccionada", 'success');

		showMessage("Ejecutando migración de estructura y datos...", 'info');

		$statements = explodeStatements($sqlContent);
		$executedStatements = 0;
		$skippedStatements = 0;

		foreach ($statements as $statement) {
			$statement = trim($statement);

			if (empty($statement) || strpos($statement, '--') === 0) {
				continue;
			}

			if (
				stripos($statement, 'CREATE DATABASE') !== false ||
				stripos($statement, 'USE ') !== false
			) {
				$skippedStatements++;
				continue;
			}

			try {
				$pdo->exec($statement);
				$executedStatements++;
			} catch (PDOException $e) {
				if (strpos($e->getMessage(), 'already exists') !== false) {
					showMessage("Tabla ya existe, saltando...", 'warning');
					$skippedStatements++;
				} else {
					throw $e;
				}
			}
		}

		showMessage("Verificando estructura de base de datos...", 'info');
		$tablesCreated = verifyTables($pdo);

		showMessage("╔════════════════════════════════════════════════════════════════╗", 'success');
		showMessage("║                    MIGRACIÓN COMPLETADA                       ║", 'success');
		showMessage("║                                                                ║", 'success');
		showMessage("║  • Base de datos: " . str_pad(DB_NAME, 43) . " ║", 'success');
		showMessage("║  • Sentencias ejecutadas: " . str_pad($executedStatements, 35) . " ║", 'success');
		showMessage("║  • Sentencias omitidas: " . str_pad($skippedStatements, 37) . " ║", 'success');
		showMessage("║  • Tablas creadas: " . str_pad($tablesCreated, 42) . " ║", 'success');
		showMessage("║                                                                ║", 'success');
		showMessage("╚════════════════════════════════════════════════════════════════╝", 'success');
		showMessage("\nLa base de datos está lista para ser utilizada!", 'success');
		showMessage("Credenciales por defecto: Usuario 'Administrador', Contraseña 'Administrador'", 'info');
	} catch (Exception $e) {
		showMessage("Error durante la migración: " . $e->getMessage(), 'error');
		showMessage("Línea: " . $e->getLine() . " en " . $e->getFile(), 'error');
		exit(1);
	}
}

/**
 * Prepara el contenido SQL eliminando elementos problemáticos
 */
function prepareSqlContent($content)
{
	$content = preg_replace('/^--.*$/m', '', $content);

	$content = preg_replace('/\/\*!40\d{3}.*?\*\/;?/s', '', $content);
	$content = preg_replace('/SET SQL_MODE.*?;/i', '', $content);
	$content = preg_replace('/START TRANSACTION;/i', '', $content);
	$content = preg_replace('/SET time_zone.*?;/i', '', $content);
	$content = preg_replace('/COMMIT;/i', '', $content);

	return $content;
}

/**
 * Divide el contenido SQL en sentencias individuales
 */
function explodeStatements($content)
{
	$statements = [];
	$current = '';
	$inString = false;
	$stringChar = '';
	$escaped = false;

	for ($i = 0; $i < strlen($content); $i++) {
		$char = $content[$i];

		if ($escaped) {
			$current .= $char;
			$escaped = false;
			continue;
		}

		if ($char === '\\') {
			$escaped = true;
			$current .= $char;
			continue;
		}

		if (!$inString && ($char === '"' || $char === "'")) {
			$inString = true;
			$stringChar = $char;
			$current .= $char;
			continue;
		}

		if ($inString && $char === $stringChar) {
			$inString = false;
			$current .= $char;
			continue;
		}

		if (!$inString && $char === ';') {
			if (trim($current)) {
				$statements[] = $current;
			}
			$current = '';
			continue;
		}

		$current .= $char;
	}

	if (trim($current)) {
		$statements[] = $current;
	}

	return $statements;
}

/**
 * Verifica que las tablas principales se hayan creado
 */
function verifyTables($pdo)
{
	$expectedTables = ['caja', 'categoria', 'cliente', 'empresa', 'producto', 'usuario', 'venta', 'venta_detalle'];
	$query = "SHOW TABLES";
	$stmt = $pdo->query($query);
	$existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);

	$tablesCreated = 0;
	foreach ($expectedTables as $table) {
		if (in_array($table, $existingTables)) {
			$tablesCreated++;
		}
	}

	return $tablesCreated . '/' . count($expectedTables);
}

if (php_sapi_name() !== 'cli') {
	die("Este script debe ejecutarse desde la línea de comandos.\nUso: php migrate.php\n");
}

runMigration();
