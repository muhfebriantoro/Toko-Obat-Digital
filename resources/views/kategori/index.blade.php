@extends('layouts.admin')
@section('title', 'Kategori Obat')

@section('content')
<section id="kategori-section" class="content-section active">
    <div class="section-header">
        <h3>Kelola Data Kategori Obat</h3>
        <button type="button" class="btn-add" onclick="openKategoriModal()">+ Tambah Kategori</button>
    </div>

    @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash flash-error">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Gambar</th><th>Nama Kategori</th><th>Deskripsi Singkat</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if ($k->gambar)
                            <img class="thumb" src="{{ asset('storage/' . $k->gambar) }}" alt="{{ $k->nama_kategori }}">
                        @else
                            <span class="no-img">-</span>
                        @endif
                    </td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>{{ $k->deskripsi }}</td>
                    <td>
                        <div class="action-btns">
                            <button type="button" class="btn-edit"
                                    data-id="{{ $k->id_kategori }}"
                                    data-action="{{ route('kategori.update', $k) }}"
                                    data-nama="{{ $k->nama_kategori }}"
                                    data-deskripsi="{{ $k->deskripsi }}"
                                    data-gambar="{{ $k->gambar ? asset('storage/' . $k->gambar) : '' }}"
                                    onclick="openKategoriModal(this)">Edit</button>

                            <form method="POST" action="{{ route('kategori.destroy', $k) }}" style="margin:0"
                                  onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty-row">Belum ada kategori. Klik "+ Tambah Kategori".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- Modal Tambah/Edit: satu form dipakai berdua --}}
<div class="modal" id="kategori-modal">
    <div class="modal-content">
        <h3 id="kategori-modal-title">Tambah Kategori</h3>
        <form method="POST" action="{{ route('kategori.store') }}" id="kategori-form"
              data-store-url="{{ route('kategori.store') }}" enctype="multipart/form-data">
            @csrf
            {{-- aktif hanya saat edit, supaya form dibaca Laravel sebagai PUT --}}
            <input type="hidden" name="_method" value="PUT" id="kategori-method" disabled>
            <input type="hidden" name="edit_id" id="kategori-id">

            <div class="form-group">
                <label for="kat-nama">Nama Kategori</label>
                <input type="text" id="kat-nama" name="nama_kategori" maxlength="100" required
                       placeholder="Contoh: Vitamin & Suplemen">
            </div>
            <div class="form-group">
                <label for="kat-desc">Deskripsi</label>
                <input type="text" id="kat-desc" name="deskripsi" maxlength="255"
                       placeholder="Contoh: Daya Tahan, Mineral">
            </div>
            <div class="form-group">
                <label for="kat-gambar">Gambar (JPG/PNG/GIF/WEBP, maks 2 MB)</label>
                <input type="file" id="kat-gambar" name="gambar" accept="image/jpeg,image/png,image/gif,image/webp">
                <div id="kat-preview-wrap" class="preview-wrap">
                    <img id="kat-preview" alt="Pratinjau gambar">
                    <small id="kat-preview-note"></small>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeKategoriModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Jika validasi gagal, buka lagi modal dengan isian sebelumnya --}}
@if ($errors->any())
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editId = @json(old('edit_id'));
        openKategoriModal();
        if (editId) {   // gagal saat edit: kembalikan form ke mode edit
            var form = document.getElementById('kategori-form');
            form.action = @json(url('kategori')) + '/' + editId;
            document.getElementById('kategori-method').disabled = false;
            document.getElementById('kategori-id').value = editId;
            document.getElementById('kategori-modal-title').textContent = 'Edit Kategori';
        }
        document.getElementById('kat-nama').value = @json(old('nama_kategori'));
        document.getElementById('kat-desc').value = @json(old('deskripsi'));
    });
</script>
@endpush
@endif