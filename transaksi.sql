-- Jalankan di phpMyAdmin: pilih database db_tobatdigl -> tab SQL -> tempel -> Go
-- Struktur sama dengan tabel transaksi di db_tobatdig (tanpa foreign key ke tabel pengguna,
-- karena db_tobatdigl belum punya tabel pengguna; kolom id_pengguna dibiarkan kosong/NULL).
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id_transaksi` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pembeli` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('Selesai','Diproses','Tertunda') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Diproses',
  `tanggal_transaksi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_pengguna` int UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`),
  UNIQUE KEY `uq_transaksi_kode` (`kode_transaksi`),
  KEY `idx_transaksi_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
