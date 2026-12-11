<?php

require_once __DIR__ . '/../Controllers/DashboardController.php';


// GET: Get dashboard data (Admin only)
if ($method === 'GET' && $action === 'dashboard') {

    // Check admin authorization
    if (
        !isset($_SESSION['user_id']) ||
        !isset($_SESSION['user_role']) ||
        $_SESSION['user_role'] !== 'admin'
    ) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Admin only.'
        ]);

        exit;
    }

    $dashboardController = new DashboardController($conn);

    $dashboardController->getDashboardData();

    exit;
}

?>