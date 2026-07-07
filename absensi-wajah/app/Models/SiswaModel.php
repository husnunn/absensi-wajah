<?php

namespace App\Models;
use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table      = 'siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nisn', 'nama', 'jenis_kelamin', 'kelas', 'nomor_wa', 'vektor_wajah'];
}