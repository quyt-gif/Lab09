<?php
$controller = $_GET['controller'] ?? 'book';
$action     = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = "../app/controllers/$controllerName.php";

if (!file_exists($controllerFile)) {
    die("Controller không tồn tại");
}

require_once $controllerFile;

$ctr = new $controllerName();

if (!method_exists($ctr, $action)) {
    die("Action không tồn tại");
}

$ctr->$action();
