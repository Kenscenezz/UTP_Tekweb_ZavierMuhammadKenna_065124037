<?php
include 'config/koneksi.php';

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Products - SprintX Store</title>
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
        <div class="admin-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Product Data</h2>
                    <p class="text-muted mb-0">
                        Admin page for managing SprintX Store running shoe products.
                    </p>
                </div>

                <a href="form_product.php" class="btn btn-warning">
                    + Add Product
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Sizes</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($product = mysqli_fetch_assoc($result)) :
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <img src="assets/img/<?php echo $product['image']; ?>" 
                                         width="80" 
                                         class="rounded" 
                                         alt="<?php echo $product['name']; ?>">
                                </td>

                                <td><?php echo $product['name']; ?></td>

                                <td><?php echo $product['category']; ?></td>

                                <td>
                                    Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php echo $product['stock']; ?> pcs
                                </td>

                                <td>
                                    EU <?php echo $product['sizes']; ?>
                                </td>

                                <td>
                                    <a href="form_product.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this product?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                        <?php if (mysqli_num_rows($result) == 0) : ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No product data available.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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