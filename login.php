
<?php
session_start();

if (isset($_SESSION["loggedinuser"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SkateBox</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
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

        .login-box {
            background-color: white;
            width: 450px;
            padding: 40px;
            margin: 40px 0;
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
                <a href="login.php" class="btn btn-warning">Login</a>
            </div>
        </div>
    </nav>

    <!-- Login form -->
    <main>
        <div class="login-box">
            <h2 class="text-center fw-bold mb-2">Welcome Back</h2>
            <p class="text-center text-muted mb-4">Login to your SkateBox account</p>

            <?php if (isset($_GET["registered"])): ?>
                <div class="alert alert-success">
                    Account created successfully! You can now log in.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET["error"])): ?>
                <div class="alert alert-danger">
                    <?php
                    if ($_GET["error"] == "empty") {
                        echo "Please enter your username and password.";
                    } else {
                        echo "Invalid username or password.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <form action="processlogin.php" method="POST">
                <div class="mb-3">
                    <label for="Username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="Username"
                           name="Username" placeholder="Enter your username" required>
                </div>

                <div class="mb-4">
                    <label for="Password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="Password"
                           name="Password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    Login
                </button>
            </form>

            <hr class="my-4">

            <p class="text-center text-muted mb-2">Don't have an account?</p>
            <a href="users.php" class="btn btn-outline-dark w-100">Sign Up</a>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p class="mb-0">&copy; 2026 SkateBox. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
