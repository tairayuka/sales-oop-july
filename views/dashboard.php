<?php
session_start();

require_once "../classes/Product.php"; //import Product class

// Create an object
$product = new Product;

//Call the method
$all_products = $product->getALLProducts();

?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-white">

  <nav class="navbar navbar-expand bg-white border-bottom py-2">
    <div class="container-fluid px-4">
      <a class="navbar-brand text-dark fs-3" href="dashboard.php">
        <i class="bi bi-house-door-fill"></i>
      </a>
      
      <span class="navbar-text mx-auto text-secondary fw-bold">
        Welcome, <?= $_SESSION['full_name'] ?>
      </span>
      
      <a class="nav-link text-danger fs-3 d-flex align-items-center" href="#">
        <i class="bi bi-person-fill me-1"></i>
        <i class="bi bi-x small fs-5 fw-bold"></i>
      </a>
    </div>
  </nav>

  <div class="container mt-5" style="max-width: 800px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-dark mb-0">Product List</h2>
      <a href="add-product.php" class="btn btn-link text-info p-0 fs-1 lh-1 decoration-none">
        <i class="bi bi-plus"></i>
      </a>
    </div>

    <?php if ($all_products->num_rows > 0) { ?>

    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Product Name</th>
          <th>Price</th>
          <th>Quantity</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php
        while ($product = $all_products->fetch_assoc()) {
          ?>
          <tr>
            <td><?= $product['id'] ?></td>
            <td><?= $product['product_name'] ?></td>
            <td><?= number_format($product['price'], 2) ?></td>
            <td><?= $product['quantity'] ?></td>
            <td>
              <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-warning" title="Edit">
                <i class="bi bi-pencil-fill"></i>
              </a>
              <a href="delete-product.php?id=<?= $product['id'] ?>" class="btn btn-danger" title="Delete">
                <i class="bi bi-trash-fill"></i>
              </a>
            </td>
          </tr>
          <?php
        }
        ?>
      </tbody>
    </table>

    <?php } else { ?>

    <div class="bg-dark text-center rounded-2 py-5 px-3 shadow-sm">
      <div class="py-4">
        <h3 class="text-danger fw-bold mb-4">No Records Found</h3>
        <div class="text-danger display-1 lh-1">
          <i class="bi bi-x-circle"></i>
        </div>
      </div>
    </div>

    <?php } ?>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>