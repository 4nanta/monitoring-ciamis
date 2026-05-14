<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Monitoring Ciamis</title>
    <!-- Custom fonts for this template-->
    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <!-- Samping Kiri (Gambar) -->
                            <div class="col-lg-6 d-none d-lg-block bg-login-image" style="background-image: url('https://source.unsplash.com/K979_8nOn-E/600x800');"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Monitoring Pengadaan Ciamis</h1>
                                    </div>

                                    <!-- Notifikasi Error -->
                                    <?php if (session()->getFlashdata('error')) : ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?= session()->getFlashdata('error') ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                         </button>
                                     </div>
                                    <?php endif; ?>

                                    <form class="user" action="<?= base_url('auth/login_action') ?>" method="POST">
                                        <div class="form-group">
                                            <input type="text" name="username" class="form-control" required>                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control" required>                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Login
                                        </button>
                                    </form>
                                    <hr>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('sb-admin/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/js/sb-admin-2.min.js') ?>"></script>
</body>
</html>