<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table      = 'kategori';        // bawaan Laravel akan mencari "kategoris"
    protected $primaryKey = 'id_kategori';     // bawaan Laravel adalah "id"

    // Kolom yang boleh diisi lewat create() dan update()
    protected $fillable = ['nama_kategori', 'deskripsi', 'gambar'];
}