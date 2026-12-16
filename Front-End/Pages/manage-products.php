<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.html");
    exit;
}

// Check if user is an admin
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: home.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ward | Manage Products</title>

    <link rel="stylesheet" href="../Style/manage_products.css">
    <link rel="stylesheet" href="../components/sidebar/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>

    <main class="main-content">

        <!-- Page Header -->

        <section class="page-header">

            <div>
                <h1>Manage Products</h1>
            </div>

            <button class="add-btn" onclick="openForm()">
                + Add Product
            </button>

        </section>

        <!-- Statistics -->

        <div class="stats">

            <div class="stat-card">
                <p>Total Products</p>
                <h2 id="totalProducts">0</h2>
            </div>

            <div class="stat-card">
                <p>Categories</p>
                <h2 id="totalCategories">0</h2>
            </div>

            <div class="stat-card low-stock-card" onclick="openLowStockModal()" role="button" tabindex="0"
                onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openLowStockModal(); }">

                <p>
                    Low Stock
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </p>

                <h2 id="lowStock">0</h2>

                <span class="low-stock-hint">Click to view products</span>

            </div>

        </div>

        <!-- Products Table -->

        <div class="table-container">

            <div class="table-header">

                <h2>All Products</h2>

                <input type="text" id="search" placeholder="Search products..." oninput="displayProducts()">

            </div>

            <table>

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="productList"></tbody>

            </table>

        </div>

    </main>


    <!-- Low Stock Products Modal -->

    <div class="modal" id="lowStockModal">

        <div class="modal-content low-stock-modal-content">

            <span class="close" onclick="closeLowStockModal()">&times;</span>

            <div class="low-stock-heading">

                <div class="low-stock-heading-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <h2>Low Stock Products</h2>
                    <p>These products have 4 or fewer items remaining.</p>
                </div>

            </div>

            <div class="low-stock-list-container">

                <table class="low-stock-table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Current Stock</th>
                            <th>New Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="lowStockList"></tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- Add / Edit Product Modal -->

    <div class="modal" id="productModal">

        <div class="modal-content">

            <span class="close" onclick="closeForm()">&times;</span>

            <h2 id="formTitle">Add New Product</h2>

            <form id="productForm">

                <input type="hidden" id="editId">

                <label>Product Name</label>
                <input type="text" id="name" required>

                <label>Category</label>

                <select id="category" required>
                    <option value="">Select Category</option>
                    <option value="Flowers">Flowers</option>
                    <option value="Bouquets">Bouquets</option>
                    <option value="Birthday">Birthday</option>
                    <option value="Love">Love</option>
                    <option value="Graduation">Graduation</option>
                    <option value="Just Because">Just Because</option>
                    <option value="Cards">Cards</option>
                </select>

                <label>Price</label>
                <input type="number" id="price" min="0" required>

                <label>Stock</label>
                <input type="number" id="stock" min="0" required>

                <label>Image URL or Local Path (optional)</label>
                <input type="text" id="image" placeholder="imges/flower.jpeg or https://...">

                <label>Upload Image (optional)</label>
                <input type="file" id="imageFile" accept="image/jpeg,image/png,image/webp">

                <label>Product Description (optional)</label>
                <textarea id="description" rows="3" placeholder="Write a short product description"></textarea>

                <button type="submit" class="save-btn">
                    Save Product
                </button>

            </form>

        </div>

    </div>


    <!-- Notification Pop-up -->

    <div class="notification-overlay" id="notificationModal">

        <div class="notification-box">

            <div class="notification-icon" id="notificationIcon">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2 id="notificationTitle">Success!</h2>

            <p id="notificationMessage"></p>

            <div class="notification-actions" id="notificationActions">

                <button type="button" class="notification-btn primary" id="notificationOk">
                    OK
                </button>

            </div>

        </div>

    </div>


    <script src="../JS/manage-products/manage-products.js"></script>

</body>

</html>