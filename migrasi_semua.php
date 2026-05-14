<?php
/**
 * Script Migrasi Database SQLite ke MySQL (Anti-Lag & Hemat RAM)
 * Khusus untuk project Sistem Monitoring Ciamis
 */

// 1. Konfigurasi Koneksi
try {
    $sqlite = new PDO('sqlite:writable/ciamis_final.sqlite');
    $mysql = new PDO('mysql:host=localhost;dbname=db_ciamis', 'root', '');
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "--- MEMULAI IMIGRASI DATA MASSAL ---\n";
} catch (PDOException $e) {
    die("Koneksi Gagal: " . $e->getMessage());
}

// 2. List Tabel yang akan dipindahkan
// Saya masukkan semua tabel agar migrasinya lengkap
$tables = [
    'assets', 
    'regions', 
    'provinces', 
    'packages', 
    'package_regions', 
    'package_provinces', 
    'region_metrics', 
    'province_metrics'
];

foreach ($tables as $table) {
    echo "Memindahkan tabel: [$table] ";

    // Ambil skema kolom dari baris pertama (LIMIT 1 agar hemat RAM)
    $stmt = $sqlite->query("SELECT * FROM $table LIMIT 1");
    $firstRow = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$firstRow) {
        echo "-> Kosong, skip.\n";
        continue;
    }

    // Buat struktur tabel di MySQL
    $columns = array_keys($firstRow);
    $quoted_columns = array_map(function($col) { return "`$col`"; }, $columns);
    $col_definition = implode(" TEXT, ", $quoted_columns) . " TEXT";
    
    $mysql->exec("DROP TABLE IF EXISTS `$table` ");
    $mysql->exec("CREATE TABLE `$table` ($col_definition)");

    // Persiapkan query insert
    $placeholders = implode(',', array_fill(0, count($columns), '?'));
    $insert = $mysql->prepare("INSERT INTO `$table` (" . implode(',', $quoted_columns) . ") VALUES ($placeholders)");

    // Jalankan query utama (Streaming Mode)
    $query = $sqlite->query("SELECT * FROM $table");
    
    $mysql->beginTransaction();
    $batchSize = 1000; 
    $count = 0;

    // Ambil data satu per satu (tidak pakai fetchAll agar RAM tetap lega)
    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        $insert->execute(array_values($row));
        $count++;

        // Tiap 1000 data kita commit ke database
        if ($count % $batchSize == 0) {
            $mysql->commit();
            $mysql->beginTransaction();
            echo "."; 
        }
    }
    
    $mysql->commit();
    echo " Selesai ($count baris).\n";
}

echo "\n========================================\n";
echo "MANTAP! Semua data berhasil imigrasi ke MySQL.\n";
echo "Silakan cek dashboard Bupati kamu sekarang.\n";
echo "========================================\n";