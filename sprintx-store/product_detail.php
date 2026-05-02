<?php
include 'config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: products.php");
    exit;
}

$phoneNumber = "6288210676475";

$message = "Hello SprintX Store, I want to order " . $product['name'] .
           " with price Rp " . number_format($product['price'], 0, ',', '.') .
           ". Is this product still available?";

$whatsappLink = "https://wa.me/" . $phoneNumber . "?text=" . urlencode($message);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Detail - SprintX Store</title>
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

<section class="py-5">
    <div class="container">
        <a href="products.php" class="btn btn-outline-dark mb-4">← Back to Products</a>

        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <img src="assets/img/<?php echo $product['image']; ?>" 
                     class="detail-img" 
                     alt="<?php echo $product['name']; ?>">
            </div>

            <div class="col-md-6">
                <span class="badge bg-dark mb-3">
                    <?php echo $product['category']; ?>
                </span>

                <h1 class="fw-bold">
                    <?php echo $product['name']; ?>
                </h1>

                <h3 class="text-warning fw-bold my-3">
                    Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                </h3>

                <p class="text-muted">
                    <?php echo $product['description']; ?>
                </p>

                <p>
                    <strong>Available Stock:</strong> 
                    <?php echo $product['stock']; ?> pcs
                </p>

                <div class="mb-4">
                    <strong>Available Sizes:</strong>

                    <div class="mt-2">
                        <?php
                        $sizes = explode(',', $product['sizes']);
                        foreach ($sizes as $size) :
                        ?>
                            <span class="badge bg-light text-dark border me-2 mb-2 p-2">
                                EU <?php echo trim($size); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="<?php echo $whatsappLink; ?>" target="_blank" class="btn btn-success btn-lg">
                    Order via WhatsApp
                </a>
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