<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?? 'Sistem Monitoring Ciamis' ?></title>

    <!-- LOAD CSS UTAMA -->
    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,i,300,i,400,i,600,i,700,i,800,i,900,i" rel="stylesheet">
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('sb-admin/vendor/datatables/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">

    <!-- CUSTOM WARNA CIAMIS (DARK THEME) -->
    <style>
        :root {
            --bg-main: #1a1635;
            --bg-card: #241f4b;
            --border-color: #363062;
            --accent-yellow: #facc15;
        }
        #content-wrapper, #content, .bg-white { background-color: var(--bg-main) !important; }
        .breadcrumb { background-color: var(--bg-card) !important; border: 1px solid var(--border-color); }
        .breadcrumb-item a, .breadcrumb-item.active { color: var(--accent-yellow) !important; }
        footer.sticky-footer { background-color: var(--bg-card) !important; }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Panggil Sidebar -->
        <?= $this->include('layout/v_sidebar') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Panggil Topbar -->
                <?= $this->include('layout/v_topbar') ?>

                <div class="container-fluid">
                <!-- Breadcrumb Dinamis -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb shadow-sm p-2">
                            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
                            <?php if (isset($breadcrumb)) : ?>
                                <?php foreach ($breadcrumb as $label => $link) : ?>
                                    <li class="breadcrumb-item active"><?= $label ?></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ol>
                    </nav>

                    <!-- ISI KONTEN (v_dashboard) -->
                    <?= $this->renderSection('content') ?>
                    
                </div>
            </div>
            <!-- Panggil Footer -->
            <?= $this->include('layout/v_footer') ?>
        </div>
    </div>

    <!-- LOAD JAVASCRIPT -->
    <script src="<?= base_url('sb-admin/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/js/sb-admin-2.min.js') ?>"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "paging": false, 
                "info": false,
                "language": {
                    "search": "Cari di halaman ini:"
                }
            });
        });
    </script>
</body>
</html>