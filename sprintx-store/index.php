<?php
include 'config/koneksi.php';

$query = "SELECT * FROM products LIMIT 3";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SprintX Store - Running Shoe Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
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
                <li class="nav-item"><a href="index.php" class="nav-link active">Home</a></li>
                <li class="nav-item"><a href="products.php" class="nav-link">Products</a></li>
                <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white">
                <p class="badge bg-warning text-dark mb-3">Modern Running Shoe Store</p>
                <h1 class="display-4 fw-bold">Run Faster, Move Better.</h1>
                <p class="lead mt-3">
                    SprintX Store provides modern running shoes with stylish designs,
                    comfortable materials, and reliable performance for daily runners.
                </p>
                <a href="products.php" class="btn btn-warning btn-lg mt-3">View Products</a>
            </div>

            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <img src="assets/img/hero-shoe-1.jpg" class="img-fluid hero-img" alt="Running Shoe">
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold">Why Choose SprintX?</h2>
        <p class="text-muted mb-5">
            This website helps users explore running shoes easily through a clean and responsive product catalog.
        </p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card p-4">
                    <h5 class="fw-bold">Modern Design</h5>
                    <p>Each product has a stylish look that fits active and modern lifestyles.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card p-4">
                    <h5 class="fw-bold">Dynamic Product Data</h5>
                    <p>Product data is stored in the database and can be managed through the admin page.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card p-4">
                    <h5 class="fw-bold">Responsive Layout</h5>
                    <p>The website layout adjusts properly on laptops, tablets, and mobile phones.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Featured Products</h2>
            <a href="products.php" class="btn btn-outline-dark">View All</a>
        </div>

        <div class="row g-4">
            <?php while ($product = mysqli_fetch_assoc($result)) : ?>
                <div class="col-md-4">
                    <div class="card product-card h-100">
                        <img src="assets/img/<?php echo $product['image']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo $product['name']; ?>">

                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-dark mb-2 align-self-start">
                                <?php echo $product['category']; ?>
                            </span>

                            <h5 class="card-title fw-bold">
                                <?php echo $product['name']; ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?php echo substr($product['description'], 0, 90); ?>...
                            </p>

                            <p class="mb-1">
                                <strong>Stock:</strong> <?php echo $product['stock']; ?> pcs
                            </p>

                            <h5 class="text-warning fw-bold">
                                Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                            </h5>

                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-dark w-100 mt-auto">
                                Product Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">© 2026 SprintX Store</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>