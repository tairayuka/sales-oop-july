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
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-white">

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

  <div class="container mt-5" style="max-width: 550px;">

    <div class="text-warning fw-bold d-flex align-items-center justify-content-start display-5 mb-4">
      <i class="bi bi-pencil-square me-2"></i>
      <span>Edit Product</span>
    </div>

    <form action="../actions/edit-product.php" method="post">
      <input type="hidden" name="id" value="<?= $data['id'] ?>">

      <div class="mb-3">
        <label for="productName" class="form-label text-secondary fw-semibold small mb-1">Product Name</label>
        <input type="text" id="productName" name="product_name" class="form-control border-secondary-subtle rounded-1 py-2" value="<?= $data['product_name'] ?>">
      </div>

      <div class="row g-4 mb-4">
        <div class="col-6">
          <label for="price" class="form-label text-secondary fw-semibold small mb-1">Price</label>
          <div class="input-group">
            <span class="input-group-text bg-body-secondary border-secondary-subtle text-secondary rounded-start-1 px-3">$</span>
            <input type="text" id="price" name="price" class="form-control border-secondary-subtle rounded-end-1 py-2" value="<?= $data['price'] ?>">
          </div>
        </div>

        <div class="col-6">
          <label for="quantity" class="form-label text-secondary fw-semibold small mb-1">Quantity</label>
          <input type="text" id="quantity" name="quantity" class="form-control border-secondary-subtle rounded-1 py-2" value="<?= $data['quantity'] ?>">
        </div>
      </div>

      <div class="mt-4 pt-2">
        <button type="submit" class="btn btn-warning w-100 rounded-1 py-2 fw-semibold">Edit</button>
      </div>
    </form>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>