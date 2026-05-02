<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact - SprintX Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">SprintX Store</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="products.php" class="nav-link">Products</a></li>
                <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link active">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="fw-bold">Contact Us</h1>
        <p class="mb-0">Get in touch with SprintX Store for product information and orders.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold">SprintX Store</h2>

                <p class="text-muted">
                    SprintX Store is a running shoe store website built with PHP and MySQL.
                    This website provides a product catalog, product detail page, WhatsApp ordering,
                    and an admin CRUD system for managing product data.
                </p>

                <p><strong>Name:</strong> Zavier Muhammad Kenna</p>
                <p><strong>NPM:</strong> 065124037</p>
                <p><strong>WhatsApp:</strong> +62 882-1067-6475</p>
                <p><strong>Location:</strong> Bogor, Indonesia</p>

                <a href="https://wa.me/6288210676475" target="_blank" class="btn btn-success">
                    Chat on WhatsApp
                </a>
            </div>

            <div class="col-md-6">
                <div class="admin-card bg-light p-4">
                    <h4 class="fw-bold mb-3">Store Information</h4>

                    <div class="mb-3">
                        <h6 class="fw-bold">Fast Ordering</h6>
                        <p class="text-muted mb-0">
                            Customers can order products directly through WhatsApp for faster communication.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">Available Products</h6>
                        <p class="text-muted mb-0">
                            SprintX Store offers running shoes with modern designs, comfortable materials,
                            and various available sizes.
                        </p>
                    </div>

                    <div>
                        <h6 class="fw-bold">Admin Management</h6>
                        <p class="text-muted mb-0">
                            Product data can be added, edited, deleted, and displayed dynamically from the database.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">© 2026 SprintX Store</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>