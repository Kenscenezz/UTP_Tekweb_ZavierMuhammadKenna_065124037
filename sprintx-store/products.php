<?php
include 'config/koneksi.php';

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - SprintX Store</title>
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
                <li class="nav-item"><a href="products.php" class="nav-link active">Products</a></li>
                <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="fw-bold">Product Catalog</h1>
        <p class="mb-0">Explore our available running shoes collection at SprintX Store.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <?php while ($product = mysqli_fetch_assoc($result)) : ?>
                <div class="col-md-6 col-lg-3">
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
                                <?php echo substr($product['description'], 0, 80); ?>...
                            </p>

                            <p class="mb-1">
                                <strong>Stock:</strong> <?php echo $product['stock']; ?> pcs
                            </p>

                            <p class="mb-2">
                                <strong>Sizes:</strong> EU <?php echo $product['sizes']; ?>
                            </p>

                            <h5 class="text-warning fw-bold">
                                Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                            </h5>

                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-dark mt-auto">
                                View Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($result) == 0) : ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        No products available.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">© 2026 SprintX Store</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>