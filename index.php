<?php

require_once "./config/env.php";
require_once "./config/app.php";
require_once "./autoload.php";

/*---------- Iniciando sesion ----------*/
require_once "./app/views/inc/session_start.php";

if (isset($_GET['views'])) {
    $url = explode("/", $_GET['views']);
} else {
    $request_uri = $_SERVER['REQUEST_URI'];
    $path = parse_url($request_uri, PHP_URL_PATH);
    $path = ltrim($path, '/');

    if (empty($path) || $path === 'index.php') {
        $url = ["login"];
    } else {
        $url = explode("/", $path);
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <?php require_once "./app/views/inc/head.php"; ?>
</head>

<body>
    <?php

    use app\controllers\viewsController;
    use app\controllers\loginController;

    $insLogin = new loginController();

    $viewsController = new viewsController();
    $vista = $viewsController->obtenerVistasControlador($url[0]);

    if ($vista == "login" || $vista == "404") {
        require_once "./app/views/content/" . $vista . "-view.php";
    } else {
    ?>
        <main class="page-container">
            <?php
            # Cerrar sesion #
            if ((!isset($_SESSION['id']) || $_SESSION['id'] == "") || (!isset($_SESSION['usuario']) || $_SESSION['usuario'] == "")) {
                $insLogin->cerrarSesionControlador();
                exit();
            }
            require_once "./app/views/inc/navlateral.php";
            ?>
            <section class="full-width pageContent scroll" id="pageContent">
                <?php
                require_once "./app/views/inc/navbar.php";

                require_once $vista;

                // require_once "./app/views/inc/footer.php";
                ?>
            </section>
        </main>
    <?php
    }

    require_once "./app/views/inc/script.php";
    ?>
</body>

</html>