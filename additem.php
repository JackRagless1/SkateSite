
<?php
session_start();

// seller verify
if (!isset($_SESSION["loggedinuser"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["Type"]) || $_SESSION["Type"] != 1) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sell an Item - SkateBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex-grow: 1;
        }

        .navbar {
            padding: 15px 0;
        }

        .navbar-nav {
            flex-direction: row;
            gap: 20px;
        }

        .navbar-nav .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 5px;
            min-width: 180px;
            z-index: 1000;
        }

        .item-box {
            background-color: white;
            width: 600px;
            padding: 40px;
            margin: 40px auto;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: #212529;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand fw-bold fs-3" href="index.php">SkateBox</a>

            <div class="d-flex align-items-center gap-4">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="products.php?category=0">Decks</a></li>
                            <li><a class="dropdown-item" href="products.php?category=1">Trucks</a></li>
                            <li><a class="dropdown-item" href="products.php?category=2">Wheels</a></li>
                            <li><a class="dropdown-item" href="products.php?category=3">Bearings</a></li>
                            <li><a class="dropdown-item" href="products.php?category=4">Grip Tape</a></li>
                            <li><a class="dropdown-item" href="products.php?category=5">Accessories</a></li>
                            <li><a class="dropdown-item" href="products.php?category=6">Boards</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">All Products</a>
                    </li>
                </ul>

                <a href="wishlist.php" class="btn btn-outline-light">Wishlist</a>
                <a href="basket.php" class="btn btn-outline-light">Basket</a>
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Sell an item form -->
    <main>
        <div class="item-box">
            <h2 class="text-center fw-bold mb-2">Sell an Item</h2>
            <p class="text-center text-muted mb-4">
                Enter details of item
            </p>

            <form action="processitem.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="itemName" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="itemName"
                           name="itemName" required>
                </div>

                <div class="mb-3">
                    <label for="descrip" class="form-label">Description</label>
                    <textarea class="form-control" id="descrip"
                              name="descrip" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="catID" class="form-label">Category</label>
                    <select class="form-select" id="catID" name="catID" required>
                        <option value="">Select a category</option>
                        <option value="0">Decks</option>
                        <option value="1">Trucks</option>
                        <option value="2">Wheels</option>
                        <option value="3">Bearings</option>
                        <option value="4">Grip Tape</option>
                        <option value="5">Accessories</option>
                        <option value="6">Boards</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price (£)</label>
                    <input type="number" class="form-control" id="price"
                           name="price" min="0.01" max="9999.99" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">Stock Quantity</label>
                    <input type="number" class="form-control" id="stock"
                           name="stock" min="1" step="1" required>
                </div>

                <div class="mb-4">
                    <label for="photo" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="photo"
                           name="photo" accept=".jpg,.jpeg,.png,.webp" required>
                </div>

                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    List Item for Sale
                </button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p class="mb-0">&copy; 2026 SkateBox. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
