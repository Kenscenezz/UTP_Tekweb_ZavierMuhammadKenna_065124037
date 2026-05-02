<?php
include 'config/koneksi.php';

$id = "";
$name = "";
$category = "";
$price = "";
$stock = "";
$sizes = "";
$image = "";
$description = "";
$title = "Add Product";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $name = $product['name'];
        $category = $product['category'];
        $price = $product['price'];
        $stock = $product['stock'];
        $sizes = $product['sizes'];
        $image = $product['image'];
        $description = $product['description'];
        $title = "Edit Product";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> - SprintX Store</title>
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
                <li class="nav-item"><a href="admin.php" class="nav-link active">Admin</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="admin-card bg-white p-4 mx-auto" style="max-width: 800px;">
            <h2 class="fw-bold mb-4">
                <?php echo $title; ?>
            </h2>

            <form action="save_product.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $name; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="<?php echo $category; ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $price; ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" value="<?php echo $stock; ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Available Sizes</label>
                    <input type="text" name="sizes" class="form-control" value="<?php echo $sizes; ?>" placeholder="Example: 39, 40, 41, 42, 43" required>
                    <small class="text-muted">Separate each size using comma.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image File Name</label>
                    <input type="text" name="image" class="form-control" value="<?php echo $image; ?>" placeholder="Example: shoe-1.jpg" required>
                    <small class="text-muted">Image file must be stored inside assets/img/ folder.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Description</label>
                    <textarea name="description" class="form-control" rows="5" required><?php echo $description; ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">Save Product</button>
                    <a href="admin.php" class="btn btn-outline-dark">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">© 2026 SprintX Store</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>