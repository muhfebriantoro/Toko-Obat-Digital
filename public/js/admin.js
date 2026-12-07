// Interaksi dashboard admin: sidebar (mobile) & modal CRUD Kategori

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}

function openKategoriModal(btn) {
    var modal = document.getElementById('kategori-modal');
    var form  = document.getElementById('kategori-form');
    var edit  = !!btn;
    document.getElementById('kategori-modal-title').textContent = edit ? 'Edit Kategori' : 'Tambah Kategori';
    form.action = edit ? btn.dataset.action : form.dataset.storeUrl;      // PUT ke /kategori/{id} atau POST ke /kategori
    document.getElementById('kategori-method').disabled = !edit;          // _method=PUT hanya saat edit
    document.getElementById('kategori-id').value = edit ? btn.dataset.id : '';
    document.getElementById('kat-nama').value    = edit ? btn.dataset.nama : '';
    document.getElementById('kat-desc').value   = edit ? btn.dataset.deskripsi : '';
    document.getElementById('kat-gambar').value = '';
    if (edit && btn.dataset.gambar) showPreview(btn.dataset.gambar, 'Gambar saat ini (pilih file baru untuk mengganti)');
    else showPreview('', '');
    modal.classList.add('active');
    document.getElementById('kat-nama').focus();
}

function showPreview(src, note) {
    var img = document.getElementById('kat-preview');
    document.getElementById('kat-preview-wrap').style.display = src ? 'flex' : 'none';
    if (src) img.src = src; else img.removeAttribute('src');
    document.getElementById('kat-preview-note').textContent = note;
}

function closeKategoriModal() {
    document.getElementById('kategori-modal').classList.remove('active');
}

// ---------- Modal Transaksi ----------
// Tanpa argumen = mode Tambah; dengan tombol Edit = mode Ubah (form terisi data baris).
function openTransaksiModal(btn) {
    var form = document.getElementById('transaksi-form');
    var edit = !!btn;
    document.getElementById('transaksi-modal-title').textContent = edit ? 'Edit Transaksi' : 'Tambah Transaksi';
    form.action = edit ? btn.dataset.action : form.dataset.storeUrl;     // PUT ke /transaksi/{id} atau POST ke /transaksi
    document.getElementById('transaksi-method').disabled = !edit;        // _method=PUT hanya saat edit
    document.getElementById('transaksi-id').value = edit ? btn.dataset.id : '';
    document.getElementById('trx-pembeli').value  = edit ? btn.dataset.pembeli : '';
    document.getElementById('trx-harga').value    = edit ? btn.dataset.harga : '';
    document.getElementById('trx-status').value   = edit ? btn.dataset.status : 'Diproses';
    document.getElementById('trx-kode').value     = edit ? btn.dataset.kode : '';
    document.getElementById('trx-kode-wrap').style.display = edit ? 'block' : 'none';  // kode dibuat otomatis
    document.getElementById('transaksi-modal').classList.add('active');
    document.getElementById('trx-pembeli').focus();
}

function closeTransaksiModal() {
    document.getElementById('transaksi-modal').classList.remove('active');
}

document.addEventListener('DOMContentLoaded', function () {
    // klik area gelap di luar kotak = tutup; tombol Esc = tutup
    var kat = document.getElementById('kategori-modal');
    var trx = document.getElementById('transaksi-modal');
    [[kat, closeKategoriModal], [trx, closeTransaksiModal]].forEach(function (m) {
        if (!m[0]) return;
        m[0].addEventListener('click', function (e) { if (e.target === m[0]) m[1](); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') m[1](); });
    });

    // Kategori: pratinjau saat memilih file; tolak file > 2 MB langsung di browser
    var file = document.getElementById('kat-gambar');
    if (file) file.addEventListener('change', function () {
        var f = this.files[0];
        if (!f) { showPreview('', ''); return; }
        if (f.size > 2 * 1024 * 1024) { alert('Ukuran gambar maksimal 2 MB.'); this.value = ''; showPreview('', ''); return; }
        showPreview(URL.createObjectURL(f), 'Pratinjau gambar baru');
    });
});
