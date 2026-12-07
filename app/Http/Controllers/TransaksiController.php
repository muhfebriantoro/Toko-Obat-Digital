<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    // READ: tampilkan semua transaksi (terbaru di atas)
    public function index()
    {
        $daftar = Transaksi::orderByDesc('id_transaksi')->get();
        return view('transaksi.index', compact('daftar'));
    }

    // CREATE: simpan transaksi baru
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Kode dibuat otomatis, mis. TRX261206-4821. Diulang bila kebetulan kembar.
        $transaksi = null;
        for ($i = 0; $i < 5 && !$transaksi; $i++) {
            try {
                $transaksi = Transaksi::create($data + [
                    'kode_transaksi'    => 'TRX' . now()->format('ymd') . '-' . random_int(1000, 9999),
                    'tanggal_transaksi' => now(),
                    'id_pengguna'       => null,   // belum ada login di project Laravel ini
                ]);
            } catch (UniqueConstraintViolationException $e) {
                // kode kembar: coba lagi dengan angka acak baru
            }
        }

        if (!$transaksi) {
            return back()->withInput()->withErrors(['nama_pembeli' => 'Gagal membuat kode transaksi, coba lagi.']);
        }

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi ' . $transaksi->kode_transaksi . ' berhasil ditambahkan.');
    }

    // UPDATE: ubah transaksi (kode & tanggal tidak berubah)
    public function update(Request $request, Transaksi $transaksi)
    {
        $transaksi->update($this->validasi($request));

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi ' . $transaksi->kode_transaksi . ' berhasil diperbarui.');
    }

    // DELETE: hapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    // REPORT PDF (dompdf): GET /transaksi/cetak  atau  /transaksi/cetak?status=Selesai
    public function cetak(Request $request)
    {
        $status = $request->query('status');
        if (!in_array($status, Transaksi::STATUS, true)) {
            $status = null;   // kosong / tidak dikenal = semua status
        }

        $daftar = Transaksi::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('id_transaksi')
            ->get();

        $pdf = Pdf::loadView('transaksi.pdf', [
            'daftar'       => $daftar,
            'status'       => $status,
            'jumlah'       => $daftar->count(),
            'total'        => $daftar->sum('total_harga'),
            'tanggalCetak' => now(),
        ])->setPaper('a4', 'portrait');

        $nama = 'laporan-transaksi' . ($status ? '-' . strtolower($status) : '') . '-' . now()->format('Ymd') . '.pdf';

        return $pdf->stream($nama);        // dibuka di browser. Ganti ->download($nama) agar langsung terunduh
    }

    // Aturan validasi dipakai bersama oleh store() dan update()
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_pembeli' => 'required|string|max:100',
            'total_harga'  => 'required|numeric|min:0|max:9999999999.99|decimal:0,2',
            'status'       => ['required', Rule::in(Transaksi::STATUS)],
        ], [
            'required'    => ':attribute wajib diisi.',
            'max'         => ':attribute terlalu besar / panjang.',
            'numeric'     => ':attribute harus berupa angka.',
            'min'         => ':attribute tidak boleh negatif.',
            'decimal'     => ':attribute maksimal 2 angka di belakang koma.',
            'status.in'   => 'Status tidak valid.',
        ], [
            'nama_pembeli' => 'Nama pembeli',
            'total_harga'  => 'Total harga',
            'status'       => 'Status',
        ]);
    }
}
