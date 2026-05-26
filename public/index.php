<?php

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/config/connection.php';
require_once ROOT_PATH . '/app/Core/helpers.php';
require_once ROOT_PATH . '/app/Models/Task.php';
require_once ROOT_PATH . '/app/Controllers/TaskController.php';

$controller = new TaskController($pdo);

$action = $_GET['action'] ?? 'index';

if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store();
} elseif ($action === 'show') {
    $controller->show();
} elseif ($action === 'edit') {
    $controller->edit();
} elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update();
} elseif ($action === 'done' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->done();
} else {
    $controller->index();
}
