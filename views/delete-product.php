<?php
session_start();

require_once "../classes/Product.php"; //import Product class

// Create an object
$product = new Product;

// Call the method
$data = $product->getProduct($_GET['id']);

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-white">
    <!-- insert nabvar -->
    <nav class="navbar navbar-expand bg-white border-bottom py-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-dark fs-3" href="dashboard.php">
                <i class="bi bi-house-door-fill"></i>
            </a>

            <a class="nav-link text-danger fs-3 ms-auto d-flex align-items-center" href="#">
                <i class="bi bi-person-fill me-1"></i>
                <i class="bi bi-x small fs-5 fw-bold"></i>
            </a>
        </div>
    </nav>
    <main class="row justify-content-center gx-0 mt-5">
        <div class="col-4 text-center">
            <!-- insert icon -->
            <i class="bi bi-exclamation-triangle-fill text-warning display-4 d-block mb-2 mx-auto"></i>
            <h2 class="text-danger mb-5">DELETE PRODUCT</h2>

            <p class="fw-bold">Are you sure you want to delete "<?= $data['product_name'] ?>"?</p>

            <div class="row">
                <div class="col">
                    <a href="dashboard.php" class="btn btn-secondary w-100">Cancel</a>
                </div>
                <div class="col">
                    <form action="../actions/delete-product.php" method="post">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                        <button type="submit" class="btn btn-outline-danger w-100">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>

</html>