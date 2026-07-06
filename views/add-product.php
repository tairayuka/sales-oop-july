<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product Modal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light vh-100 d-flex align-items-center justify-content-center">

  <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
      <div class="modal-content border-0 rounded-3 p-4 bg-white">
        
        <div class="d-flex justify-content-end">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body px-4">
          
          <div class="text-info-emphasis fw-bold d-flex align-items-center justify-content-center display-5 mb-4">
            <i class="bi bi-box-seam-fill text-info me-3"></i>
            <span class="text-info fw-bold">Add Product</span>
          </div>

          <form action="../actions/add-product.php" method="post">
            <div class="mb-3">
              <label for="productName" class="form-label text-secondary fw-semibold small mb-1">Product Name</label>
              <input type="text" id="productName" name="product_name" class="form-control border-secondary-subtle rounded-1 py-2" placeholder="">
            </div>

            <div class="row g-4 mb-4">
              <div class="col-6">
                <label for="price" class="form-label text-secondary fw-semibold small mb-1">Price</label>
                <div class="input-group">
                  <span class="input-group-text bg-body-secondary border-secondary-subtle text-secondary rounded-start-1 px-3">$</span>
                  <input type="text" id="price" name="price" class="form-control border-secondary-subtle rounded-end-1 py-2" placeholder="">
                </div>
              </div>
              
              <div class="col-6">
                <label for="quantity" class="form-label text-secondary fw-semibold small mb-1">Quantity</label>
                <input type="text" id="quantity" name="quantity" class="form-control border-secondary-subtle rounded-1 py-2" placeholder="">
              </div>
            </div>

            <div class="mt-4 pt-2">
              <button type="submit" class="btn btn-info text-dark w-100 rounded-1 py-2 fw-semibold">Add</button>
            </div>
          </form>

        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    const myModal = new bootstrap.Modal(document.getElementById('addProductModal'));
    myModal.show();
  </script>
</body>
</html>