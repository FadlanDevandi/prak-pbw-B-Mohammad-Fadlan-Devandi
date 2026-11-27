<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nim',
        'nama',
        'email',
        'prodi',
        'angkatan',
        'ipk'
    ];

    // Database tidak menggunakan created_at dan updated_at
    protected $useTimestamps = false;
}
