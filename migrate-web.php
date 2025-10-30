<?php

/**
 * Migración Web - Sistema de Ventas
 * 
 * Script de migración que puede ejecutarse desde el navegador web
 * para configurar la base de datos inicial del sistema.
 * 
 * IMPORTANTE: Este archivo debe eliminarse después de la instalación por seguridad
 */

// Configuración de seguridad básica
$allowExecution = true; // Cambiar a false después de la migración

if (!$allowExecution) {
	die('<!DOCTYPE html><html><head><title>Migración Deshabilitada</title></head><body><h1>Error</h1><p>La migración está deshabilitada por seguridad.</p></body></html>');
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

function showHtmlMessage($message, $type = 'info')
{
	$class = 'info';
	$icon = 'ℹ️';

	switch ($type) {
		case 'success':
			$class = 'success';
			$icon = '✅';
			break;
		case 'error':
			$class = 'error';
			$icon = '❌';
			break;
		case 'warning':
			$class = 'warning';
			$icon = '⚠️';
			break;
	}

	echo "<div class='message {$class}'>{$icon} {$message}</div>\n";
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Migración de Base de Datos - Sistema de Ventas</title>
	<style>
		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			max-width: 800px;
			margin: 0 auto;
			padding: 20px;
			background-color: #f5f5f5;
		}

		.container {
			background: white;
			padding: 30px;
			border-radius: 8px;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
		}

		.header {
			text-align: center;
			margin-bottom: 30px;
			padding-bottom: 20px;
			border-bottom: 2px solid #e0e0e0;
		}

		.header h1 {
			color: #2c3e50;
			margin-bottom: 10px;
		}

		.header p {
			color: #7f8c8d;
			margin: 0;
		}

		.message {
			padding: 12px 16px;
			margin: 10px 0;
			border-radius: 4px;
			border-left: 4px solid;
		}

		.message.success {
			background-color: #d4edda;
			border-color: #28a745;
			color: #155724;
		}

		.message.error {
			background-color: #f8d7da;
			border-color: #dc3545;
			color: #721c24;
		}

		.message.warning {
			background-color: #fff3cd;
			border-color: #ffc107;
			color: #856404;
		}

		.message.info {
			background-color: #d1ecf1;
			border-color: #17a2b8;
			color: #0c5460;
		}

		.progress-box {
			background: #f8f9fa;
			border: 1px solid #dee2e6;
			border-radius: 4px;
			padding: 20px;
			margin: 20px 0;
		}

		.summary {
			background: #e8f5e8;
			border: 2px solid #28a745;
			border-radius: 8px;
			padding: 20px;
			margin: 20px 0;
			text-align: center;
		}

		.summary h3 {
			color: #28a745;
			margin-top: 0;
		}

		.credentials {
			background: #fff3cd;
			border: 1px solid #ffc107;
			border-radius: 4px;
			padding: 15px;
			margin: 20px 0;
		}

		.btn {
			display: inline-block;
			padding: 10px 20px;
			background: #007bff;
			color: white;
			text-decoration: none;
			border-radius: 4px;
			border: none;
			cursor: pointer;
			font-size: 16px;
		}

		.btn:hover {
			background: #0056b3;
		}

		.footer {
			text-align: center;
			margin-top: 30px;
			padding-top: 20px;
			border-top: 1px solid #dee2e6;
			color: #6c757d;
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="header">
			<h1>🗄️ Migración de Base de Datos</h1>
			<p>Sistema de Ventas - Configuración Inicial</p>
		</div>

		<div class="progress-box">
			<h3>Estado de la Migración</h3>

			<?php

			try {
				showHtmlMessage("Iniciando proceso de migración...", 'info');

				$envFile = __DIR__ . '/config/env.php';
				if (!file_exists($envFile)) {
					throw new Exception("Archivo de configuración env.php no encontrado. Por favor configure la base de datos primero.");
				}

				showHtmlMessage("Archivo de configuración encontrado", 'success');

				require_once $envFile;

				if (!defined('DB_SERVER') || !defined('DB_NAME') || !defined('DB_USER') || !defined('DB_PASS')) {
					throw new Exception("Configuración de base de datos incompleta en env.php");
				}

				showHtmlMessage("Configuración de base de datos cargada correctamente", 'success');

				$sqlFile = __DIR__ . '/DB/ventas.sql';
				if (!file_exists($sqlFile)) {
					throw new Exception("Archivo de migración SQL no encontrado");
				}

				showHtmlMessage("Archivo SQL encontrado: " . basename($sqlFile), 'success');

				$sqlContent = file_get_contents($sqlFile);
				if ($sqlContent === false) {
					throw new Exception("No se pudo leer el archivo SQL");
				}

				showHtmlMessage("Contenido SQL leído correctamente (" . number_format(strlen($sqlContent)) . " bytes)", 'success');

				showHtmlMessage("Conectando al servidor MySQL...", 'info');

				$dsn = "mysql:host=" . DB_SERVER . ";charset=utf8mb4";
				$options = [
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				];

				$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
				showHtmlMessage("Conexión establecida con el servidor MySQL", 'success');

				$pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
				showHtmlMessage("Base de datos '" . DB_NAME . "' creada/verificada", 'success');

				$pdo->exec("USE `" . DB_NAME . "`");

				showHtmlMessage("Procesando estructura de base de datos...", 'info');

				$sqlContent = preg_replace('/^--.*$/m', '', $sqlContent);
				$sqlContent = preg_replace('/\/\*!40\d{3}.*?\*\/;?/s', '', $sqlContent);
				$sqlContent = preg_replace('/SET SQL_MODE.*?;/i', '', $sqlContent);
				$sqlContent = preg_replace('/START TRANSACTION;/i', '', $sqlContent);
				$sqlContent = preg_replace('/SET time_zone.*?;/i', '', $sqlContent);
				$sqlContent = preg_replace('/COMMIT;/i', '', $sqlContent);

				$statements = preg_split('/;\s*$/m', $sqlContent);
				$executedCount = 0;
				$skippedCount = 0;

				foreach ($statements as $statement) {
					$statement = trim($statement);

					if (empty($statement) || strpos($statement, '--') === 0) {
						continue;
					}

					if (
						stripos($statement, 'CREATE DATABASE') !== false ||
						stripos($statement, 'USE ') !== false
					) {
						$skippedCount++;
						continue;
					}

					try {
						if (!empty($statement)) {
							$pdo->exec($statement);
							$executedCount++;
						}
					} catch (PDOException $e) {
						if (strpos($e->getMessage(), 'already exists') === false) {
							throw $e;
						}
						$skippedCount++;
					}
				}

				$stmt = $pdo->query("SHOW TABLES");
				$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

				showHtmlMessage("Migración ejecutada correctamente", 'success');
				showHtmlMessage("Sentencias ejecutadas: {$executedCount}", 'info');
				showHtmlMessage("Sentencias omitidas: {$skippedCount}", 'info');
				showHtmlMessage("Tablas creadas: " . count($tables), 'info');

				echo "<div class='summary'>";
				echo "<h3>🎉 ¡Migración Completada Exitosamente!</h3>";
				echo "<p><strong>Base de datos:</strong> " . DB_NAME . "</p>";
				echo "<p><strong>Servidor:</strong> " . DB_SERVER . "</p>";
				echo "<p><strong>Tablas creadas:</strong> " . count($tables) . "</p>";
				echo "<p><strong>Sentencias ejecutadas:</strong> {$executedCount}</p>";
				echo "</div>";

				echo "<div class='credentials'>";
				echo "<h4>🔐 Credenciales por Defecto</h4>";
				echo "<p><strong>Usuario:</strong> Administrador</p>";
				echo "<p><strong>Contraseña:</strong> Administrador</p>";
				echo "<p><em>⚠️ Recuerde cambiar estas credenciales después del primer acceso</em></p>";
				echo "</div>";

				echo "<div style='text-align: center; margin: 20px 0;'>";
				echo "<a href='.' class='btn'>🏠 Ir al Sistema de Ventas</a>";
				echo "</div>";
			} catch (Exception $e) {
				showHtmlMessage("Error durante la migración: " . $e->getMessage(), 'error');
				showHtmlMessage("Línea: " . $e->getLine() . " en " . basename($e->getFile()), 'error');

				echo "<div class='message error'>";
				echo "<h4>❌ Migración Fallida</h4>";
				echo "<p>Por favor, verifique:</p>";
				echo "<ul>";
				echo "<li>Que el archivo config/env.php existe y está configurado correctamente</li>";
				echo "<li>Que las credenciales de la base de datos son correctas</li>";
				echo "<li>Que el servidor MySQL está ejecutándose</li>";
				echo "<li>Que el usuario tiene permisos para crear bases de datos</li>";
				echo "</ul>";
				echo "</div>";
			}

			?>
		</div>

		<div class="footer">
			<p><strong>⚠️ IMPORTANTE:</strong> Por seguridad, elimine este archivo (migrate-web.php) después de completar la migración.</p>
			<p>Sistema de Ventas &copy; 2023</p>
		</div>
	</div>
</body>

</html>