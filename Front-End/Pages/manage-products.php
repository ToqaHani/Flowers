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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <?php include __DIR__ . '/../components/sidebar/sidebar.php'; ?>

    <div class="admin-content">


        <main class="container">

            <div class="page-header">
                <div>
                    <p class="subtitle">WARD ADMIN PANEL</p>
                    <h1>Manage Products</h1>
                    <p class="description">Manage your flowers and products.</p>
                </div>

                <button class="add-btn" onclick="openForm()">
                    + Add Product
                </button>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <p>Total Products</p>
                    <h2 id="totalProducts">0</h2>
                </div>

                <div class="stat-card">
                    <p>Categories</p>
                    <h2 id="totalCategories">0</h2>
                </div>

                <div class="stat-card">
                    <p>Low Stock</p>
                    <h2 id="lowStock">0</h2>
                </div>
            </div>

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
    </div>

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

                <button type="submit" class="save-btn">Save Product</button>

            </form>

        </div>
    </div>

    <script src="../JS/manage-products/manage-products.js"></script>
</body>

</html>