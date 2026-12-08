<?php

require_once __DIR__ . "/Config/database.php";

session_start();

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$action = $_GET['action'] ?? '';

require_once __DIR__ . "/Routes/OrderRoutes.php";

require_once __DIR__ . "/Routes/ContactRoutes.php";

?>