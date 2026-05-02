<?php
include 'config/koneksi.php';

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$sizes = $_POST['sizes'];
$image = $_POST['image'];
$description = $_POST['description'];

if ($id == "") {
    $query = "INSERT INTO products (name, category, price, stock, sizes, image, description)
              VALUES ('$name', '$category', '$price', '$stock', '$sizes', '$image', '$description')";
} else {
    $query = "UPDATE products SET
              name = '$name',
              category = '$category',
              price = '$price',
              stock = '$stock',
              sizes = '$sizes',
              image = '$image',
              description = '$description'
              WHERE id = $id";
}

$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: admin.php");
} else {
    echo "Data failed to save: " . mysqli_error($conn);
}
?>