<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Modal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light vh-100 d-flex align-items-center justify-content-center">

    <button type="button" class="btn btn-primary">
        Launch demo modal
    </button>

    <div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
            <div class="modal-content border-0 rounded-3 p-4 bg-white">

                <div class="d-flex justify-content-end">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4">

                    <div class="text-danger fw-bold d-flex align-items-center justify-content-start display-5 mb-4">
                        <i class="bi bi-person-plus-fill me-2"></i>
                        <span>Registration</span>
                    </div>

                    <form action="../actions/registration.php" method="POST">

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label for="firstName" class="form-label text-secondary fw-semibold small mb-1">First Name</label>
                                <input type="text" id="firstName" name="first_name"
                                    class="form-control border-secondary-subtle rounded-1 text-muted py-2"
                                    placeholder="">
                            </div>
                            <div class="col-6">
                                <label for="lastName" class="form-label text-secondary fw-semibold small mb-1">Last Name</label>
                                <input type="text" id="lastName" name="last_name"
                                    class="form-control border-secondary-subtle rounded-1 text-muted py-2"
                                    placeholder="">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="username"
                                class="form-label text-secondary fw-semibold small mb-1">Username</label>
                            <input type="text" id="username" name="username"
                                class="form-control border-secondary-subtle rounded-1 text-muted py-2" placeholder="">
                        </div>

                        <div class="mb-4">
                            <label for="password"
                                class="form-label text-secondary fw-semibold small mb-1">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control border-secondary-subtle rounded-1 text-muted py-2" placeholder="">
                        </div>

                        <div class="mt-4">
                            <button type="submit" name="btn_register"
                                class="btn btn-danger w-100 rounded-1 py-2 fw-semibold fs-5">Register</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const regModal = new bootstrap.Modal(document.getElementById('registrationModal'));
        regModal.show();
    </script>
</body>

</html>