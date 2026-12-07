@extends('layouts.admin')
@section('title', 'Transaksi')

@section('content')
<section id="transaksi-section" class="content-section active">
    <div class="section-header">
        <h3>Kelola Data Transaksi Pembelian</h3>
        <button type="button" class="btn-add" onclick="openTransaksiModal()">+ Tambah Transaksi</button>
    </div>

    {{-- Cetak report PDF (boleh disaring berdasarkan status) --}}
    <form method="GET" action="{{ route('transaksi.cetak') }}" target="_blank" class="pdf-bar">
        <label for="pdf-status">Cetak laporan:</label>
        <select name="status" id="pdf-status">
            <option value="">Semua status</option>
            @foreach (\App\Models\Transaksi::STATUS as $s)
                <option value="{{ $s }}">{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-pdf">Cetak PDF</button>
    </form>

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
                    <th>No</th><th>ID Transaksi</th><th>Nama Pembeli</th><th>Total Harga</th>
                    <th>Status</th><th>Tanggal</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="nowrap">{{ $t->kode_transaksi }}</td>
                    <td>{{ $t->nama_pembeli }}</td>
                    <td class="nowrap">{{ $t->total_rupiah }}</td>
                    <td><span class="badge badge-{{ strtolower($t->status) }}">{{ $t->status }}</span></td>
                    <td class="nowrap">{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="action-btns">
                            <button type="button" class="btn-edit"
                                    data-id="{{ $t->id_transaksi }}"
                                    data-action="{{ route('transaksi.update', $t) }}"
                                    data-kode="{{ $t->kode_transaksi }}"
                                    data-pembeli="{{ $t->nama_pembeli }}"
                                    data-harga="{{ $t->harga_input }}"
                                    data-status="{{ $t->status }}"
                                    onclick="openTransaksiModal(this)">Edit</button>

                            <form method="POST" action="{{ route('transaksi.destroy', $t) }}" style="margin:0"
                                  onsubmit="return confirm('Hapus transaksi {{ $t->kode_transaksi }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="empty-row">Belum ada transaksi. Klik "+ Tambah Transaksi".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- Modal Tambah/Edit: satu form dipakai berdua --}}
<div class="modal" id="transaksi-modal">
    <div class="modal-content">
        <h3 id="transaksi-modal-title">Tambah Transaksi</h3>
        <form method="POST" action="{{ route('transaksi.store') }}" id="transaksi-form"
              data-store-url="{{ route('transaksi.store') }}">
            @csrf
            {{-- aktif hanya saat edit, supaya form dibaca Laravel sebagai PUT --}}
            <input type="hidden" name="_method" value="PUT" id="transaksi-method" disabled>
            <input type="hidden" name="edit_id" id="transaksi-id">

            <div class="form-group" id="trx-kode-wrap" style="display:none">
                <label>ID Transaksi</label>
                <input type="text" id="trx-kode" readonly>
            </div>
            <div class="form-group">
                <label for="trx-pembeli">Nama Pembeli</label>
                <input type="text" id="trx-pembeli" name="nama_pembeli" maxlength="100" required placeholder="Nama Pelanggan">
            </div>
            <div class="form-group">
                <label for="trx-harga">Total Harga (Rp)</label>
                <input type="number" id="trx-harga" name="total_harga" min="0" step="any" required placeholder="Contoh: 75000">
            </div>
            <div class="form-group">
                <label for="trx-status">Status</label>
                <select id="trx-status" name="status">
                    @foreach (\App\Models\Transaksi::STATUS as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeTransaksiModal()">Batal</button>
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
        openTransaksiModal();
        if (editId) {   // gagal saat edit: kembalikan form ke mode edit
            document.getElementById('transaksi-form').action = @json(url('transaksi')) + '/' + editId;
            document.getElementById('transaksi-method').disabled = false;
            document.getElementById('transaksi-id').value = editId;
            document.getElementById('transaksi-modal-title').textContent = 'Edit Transaksi';
        }
        document.getElementById('trx-pembeli').value = @json(old('nama_pembeli'));
        document.getElementById('trx-harga').value   = @json(old('total_harga'));
        document.getElementById('trx-status').value  = @json(old('status', 'Diproses'));
    });
</script>
@endpush
@endif
