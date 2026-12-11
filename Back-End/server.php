<?php

require_once __DIR__ . "/Config/database.php";

session_start();

header("Content-Type: application/json; charset=utf-8");

$method = $_SERVER['REQUEST_METHOD'];

$action = $_GET['action'] ?? '';

require_once __DIR__ . "/Routes/FlowerRoutes.php";
require_once __DIR__ . "/Routes/UsersRoutes.php";
require_once __DIR__ . "/Routes/OrderRoutes.php";
require_once __DIR__ . "/Routes/MessageRoutes.php";
require_once __DIR__ . "/Routes/DashboardRoutes.php";

?>