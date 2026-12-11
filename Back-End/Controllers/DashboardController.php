<?php

require_once __DIR__ . '/../Models/Flower.php';
require_once __DIR__ . '/../Models/Users.php';
require_once __DIR__ . '/../Models/Order.php';

final class DashboardController
{
    private $flower;
    private $user;
    private $order;

    public function __construct($db)
    {
        $this->flower = new Flower($db);
        $this->user = new User($db);
        $this->order = new Order($db);
    }

    // Get all dashboard data
    public function getDashboardData(): void
    {
        try {

            // Get flowers statistics
            $flowerStats = $this->flower->getStats();

            // Get users
            $usersResult = $this->user->getAllCustomers();

            if ($usersResult === false) {
                throw new Exception('Failed to retrieve users.');
            }

            $totalUsers = $usersResult->num_rows;
            $usersResult->free();

            // Get orders statistics
            $orderStats = $this->order->getDashboardStats();

            // Get sales overview
            $salesOverview = $this->order->getSalesOverview();

            // Get recent orders
            $recentOrders = $this->order->getRecentOrders();

            // Combine all dashboard data
            $dashboardData = [
                'total_products' => $flowerStats['total_flowers'],
                'total_orders' => $orderStats['total_orders'],
                'total_users' => $totalUsers,
                'total_revenue' => $orderStats['total_revenue'],
                'sales_overview' => $salesOverview,
                'recent_orders' => $recentOrders
            ];

            http_response_code(200);

            echo json_encode([
                'success' => true,
                'data' => $dashboardData
            ]);

        } catch (Throwable $e) {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Failed to load dashboard data.'
            ]);
        }
    }
}

?>