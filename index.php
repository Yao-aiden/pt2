<?php

if (isset($_GET['url'])) {
    $route = $_GET['url'];
    if (!is_string($route)) {
        http_response_code(404);
        exit('Controller not found!');
    }
    [$entry, $action] = array_pad(explode('/', rtrim($route, '/'), 3), 2, 'index');
    if ($entry !== '') {
        if (!in_array($entry, ['productcontroller', 'customercontroller', 'staffcontroller', 'ordercontroller', 'orderdetailcontroller'], true)) {
            http_response_code(404);
            exit('Controller not found!');
        }
        if (!in_array($action, ['index', 'save', 'edit', 'update', 'delete', 'invoice'], true)) {
            http_response_code(404);
            exit('Method not found!');
        }
        if (in_array($action, ['save', 'update'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Submit this form using POST.');
        }
        if ($entry === 'orderdetailcontroller') {
            session_start();
        }
    }
}

try {

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();

if (!empty($url[0])) {
    $controllerName = $url[0];
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    }  
  $params = array_slice($url, 2);
  $controllerFile = "controllers/$controllerName.php";
}
else {
    require_once 'views/home.php';
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}

} catch (ArgumentCountError $exception) {
    http_response_code(404);
    echo 'Missing route parameter.';
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    echo htmlspecialchars($exception->getMessage());
} catch (PDOException $exception) {
    http_response_code(409);
    echo 'Unable to save this change. Check for duplicate IDs, missing references, or records used by an order.';
}
?>
