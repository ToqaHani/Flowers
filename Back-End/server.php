<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Allow Frontend to access Backend
header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

header("Content-Type: application/json; charset=utf-8");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();

require_once __DIR__ . "/Config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

$action = $_GET['action'] ?? '';

require_once __DIR__ . "/Routes/FlowerRoutes.php";
require_once __DIR__ . "/Routes/UsersRoutes.php";
require_once __DIR__ . "/Routes/OrderRoutes.php";
require_once __DIR__ . "/Routes/MessageRoutes.php";
require_once __DIR__ . "/Routes/DashboardRoutes.php";

?>