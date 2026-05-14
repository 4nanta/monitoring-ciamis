<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table      = 'packages'; // Nama tabel hasil imigrasi tadi
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true; // PASTIKAN INI TRUE
    protected $returnType = 'array';
    
    // Sesuaikan field ini dengan kolom yang ada di tabel packages kamu
    protected $allowedFields = ['package_name', 'satker', 'budget', 'severity' , 'status'];
}