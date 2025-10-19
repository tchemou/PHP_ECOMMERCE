<?php
require_once '../config/database.php';
require_once '../config/config.php';

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home/index';
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = explode('/', $url);

if ($urlParts[0] === 'admin') {
    $controllerName = !empty($urlParts[1]) ? ucfirst($urlParts[1]) . 'Controller' : 'DashboardController';
    $controllerFile = APP_PATH . 'controllers/admin/' . $controllerName . '.php';
    $method = isset($urlParts[2]) ? $urlParts[2] : 'index';
    $params = array_slice($urlParts, 3);
} else {
    $controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'HomeController';
    $controllerFile = APP_PATH . 'controllers/' . $controllerName . '.php';
    $method = isset($urlParts[1]) ? $urlParts[1] : 'index';
    $params = array_slice($urlParts, 2);
}



if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerName)) {
        $controller = new $controllerName();

        if (method_exists($controller, $method)) {
            call_user_func_array([$controller, $method], $params);
        } else {
            http_response_code(404);
            require_once APP_PATH . 'views/errors/404.php';
        }
    } else {
        http_response_code(404);
        require_once APP_PATH . 'views/errors/404.php';
    }
} else {
    http_response_code(404);
    require_once APP_PATH . 'views/errors/404.php';
}
