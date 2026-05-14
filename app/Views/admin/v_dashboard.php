<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Monitoring Ciamis</h1>
</div>

<!-- Row Metrik -->
<div class="row">
    <!-- ... (Kode Metrik Lo Sudah Oke) ... -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Paket</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($metrik['total_paket'] ?? 0, 0, ',', '.'); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alert Flashdata -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<!-- Info Filter Pencarian -->
<?php if ($keyword): ?>
    <div class="alert alert-info">
        Menampilkan hasil pencarian untuk: <strong><?= esc($keyword) ?></strong>
        <a href="<?= base_url('admin') ?>" class="float-right text-decoration-none">✖ Hapus Filter</a>
    </div>
<?php endif; ?>

<!-- Data Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Paket Pengadaan 2026</h6>
        <!-- PROTEKSI TOMBOL TAMBAH -->
        <?php if (session()->get('role') == 'admin') : ?>
            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus fa-sm"></i> Tambah Paket
            </button>
        <?php endif; ?>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Paket</th>
                        <th>Pagu</th>
                        <th>Status</th>
                        <!-- PROTEKSI HEADER AKSI -->
                        <?php if (session()->get('role') == 'admin') : ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($packages) && is_array($packages)) : ?>
                        <?php foreach ($packages as $p) : ?>
                            <tr>
                                <td><?= $p['id']; ?></td>
                                <td><?= $p['package_name']; ?></td>
                                <td>Rp <?= number_format($p['budget'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($p['severity'] == 'high') : ?>
                                        <span class="badge badge-danger">High</span>
                                    <?php elseif ($p['severity'] == 'med') : ?>
                                        <span class="badge badge-warning">Medium</span>
                                    <?php else : ?>
                                        <span class="badge badge-success text-white">Low</span>
                                    <?php endif; ?>
                                </td>
                                <!-- PROTEKSI ISI AKSI -->
                                <?php if (session()->get('role') == 'admin') : ?>
                                <td>
                                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit<?= $p['id'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('admin/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center">Data Tidak Ditemukan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center">
            <?= $pager->links('group1', 'bootstrap_pagination') ?>
        </div>
    </div>
</div>

<!-- Modal Tambah (Cuma Admin yang bisa manggil ini lewat tombol) -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Paket Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('admin/save') ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Paket</label>
                        <input type="text" name="package_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Pagu (Budget)</label>
                        <input type="number" name="budget" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Severity</label>
                        <select name="severity" class="form-control">
                            <option value="low">Low</option>
                            <option value="med">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>