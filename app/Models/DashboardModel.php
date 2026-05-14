<?php namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model {
    protected $table = 'owner_metrics'; // Sesuaikan sama nama tabel hasil filter tadi

 public function getAnggaranPrioritas() {
    // Ambil baris metrik untuk Kab. Ciamis
    return $this->db->table('owner_metrics')
                    ->where('owner_name', 'Kab. Ciamis')
                    ->get()
                    ->getRow(); // Ambil satu baris saja
}
public function getMetrikOtomatis() {
    $db = \Config\Database::connect();
    // Pastikan nama tabelnya 'packages' sesuai hasil imigrasi tadi
    $builder = $db->table('packages'); 

    return [
        'total_paket' => $builder->countAllResults(false),
        'total_pagu'  => $builder->selectSum('budget')->get()->getRow()->budget ?? 0, // Kasih default 0
        'paket_prioritas' => $db->table('packages')->where('severity', 'high')->countAllResults(),
        'potensi_boros' => $db->table('packages')->where('severity', 'high')->selectSum('budget')->get()->getRow()->budget ?? 0,
    ];
}
}