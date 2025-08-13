<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password</title>
    <!-- Bootstrap 5 CDN -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Add this for mobile scaling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow rounded-4">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Forgot Password</h3>

                        <?php if ($this->session->flashdata('login_error')): ?>
                            <div class="alert alert-danger">
                                <?= $this->session->flashdata('login_error') ?>
                            </div>
                        <?php endif; ?>


                        <form action="<?= site_url('admin/sendreq') ?>" method="post" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email" required>
                            </div>
                            <div class="d-grid">
                                <input type="submit" class="btn btn-primary" value="Send Reset Link">
                            </div>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="<?= base_url('admin/login') ?>">Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>