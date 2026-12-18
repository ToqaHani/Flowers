document.addEventListener('DOMContentLoaded', () => {
    loadDashboard();
});


// Fetch dashboard data
async function loadDashboard() {

    try {

        const response = await fetch(
            'http://127.0.0.1:8000/Back-End/server.php?action=dashboard',
            {
                method: 'GET',
                credentials: 'include'
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Failed to load dashboard.');
        }

        const data = result.data;

        displayStatistics(data);
        displaySalesChart(data.sales_overview);
        displayRecentOrders(data.recent_orders);

    }
    catch (error) {

        console.error('Dashboard Error:', error);

    }
}


// Display statistics
function displayStatistics(data) {

    document.getElementById('totalProducts').textContent =
        data.total_products;

    document.getElementById('totalOrders').textContent =
        data.total_orders;

    document.getElementById('totalUsers').textContent =
        data.total_users;

    document.getElementById('totalRevenue').textContent =
        `${Number(data.total_revenue).toFixed(2)} EGP`;
}


// Display sales chart
function displaySalesChart(salesData) {

    const chartElement = document.getElementById('salesChart');

    if (!chartElement) return;

    const labels = salesData.map(item => item.month);

    const values = salesData.map(item => Number(item.sales));

    new Chart(chartElement, {

        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Sales',
                data: values,
                borderWidth: 2,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: false
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }

    });
}


// Get status class
function getStatusClass(status) {

    return String(status ?? '')
        .toLowerCase()
        .trim()
        .replace(/\s+/g, '-');

}


// Display recent orders
function displayRecentOrders(orders) {

    const tableBody = document.getElementById('recentOrdersTable');

    tableBody.innerHTML = '';

    if (!orders || orders.length === 0) {

        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.textContent = 'No recent orders found.';

        row.appendChild(cell);
        tableBody.appendChild(row);

        return;
    }

    orders.forEach(order => {

        const row = document.createElement('tr');

        const values = [
            order.order_id,
            order.full_name,
            order.order_date,
            Number(order.total).toFixed(2)
        ];

        values.forEach(value => {

            const cell = document.createElement('td');

            cell.textContent = value ?? '';

            row.appendChild(cell);

        });


        // Status cell
        const statusCell = document.createElement('td');

        const statusBadge = document.createElement('span');

        statusBadge.className =
            `order-status ${getStatusClass(order.order_status)}`;

        statusBadge.textContent = order.order_status ?? '';

        statusCell.appendChild(statusBadge);

        row.appendChild(statusCell);

        tableBody.appendChild(row);

    });

}