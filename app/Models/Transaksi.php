<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Barryvdh\DomPDF\Facade\Pdf;

class Transaksi extends Model
{
    // Daftar status yang boleh dipakai (dipakai validasi, form, dan filter laporan)
    public const STATUS = ['Selesai', 'Diproses', 'Tertunda'];

    protected $table      = 'transaksi';       // bawaan Laravel akan mencari "transaksis"
    protected $primaryKey = 'id_transaksi';    // bawaan Laravel adalah "id"
    public $timestamps    = false;             // tabel transaksi tidak punya created_at / updated_at

    protected $fillable = [
        'kode_transaksi', 'nama_pembeli', 'total_harga',
        'status', 'tanggal_transaksi', 'id_pengguna',
    ];

    protected function casts(): array
    {
        return [
            'total_harga'       => 'decimal:2',
            'tanggal_transaksi' => 'datetime',
        ];
    }

    // 75000 -> "Rp 75.000" (pecahan hanya ditampilkan bila ada)
    public static function rupiah($angka): string
    {
        $angka = (float) $angka;
        return 'Rp ' . number_format($angka, floor($angka) == $angka ? 0 : 2, ',', '.');
    }

    // Pemakaian di Blade: $t->total_rupiah
    protected function totalRupiah(): Attribute
    {
        return Attribute::get(fn () => self::rupiah($this->total_harga));
    }

    // Nilai untuk kolom input angka di form edit: "75000.00" -> "75000"
    protected function hargaInput(): Attribute
    {
        return Attribute::get(fn () => rtrim(rtrim(number_format((float) $this->total_harga, 2, '.', ''), '0'), '.'));
    }
}
