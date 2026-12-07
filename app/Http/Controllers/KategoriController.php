<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // READ: tampilkan semua kategori
    public function index()
    {
        $daftar = Kategori::orderBy('id_kategori')->get();
        return view('kategori.index', compact('daftar'));
    }

    // CREATE: simpan kategori baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori',
            'deskripsi'     => 'nullable|string|max:255',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048', // maks 2 MB
        ]);

        if ($request->hasFile('gambar')) {
            // disimpan di storage/app/public/kategori dengan nama acak
            $data['gambar'] = $request->file('gambar')->store('kategori', 'public');
        }

        Kategori::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori "' . $data['nama_kategori'] . '" berhasil ditambahkan.');
    }

    // UPDATE: ubah kategori (Laravel otomatis mencari baris dari {kategori} di URL)
    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => [
                'required', 'string', 'max:100',
                // nama tidak boleh kembar, kecuali dengan dirinya sendiri
                Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori'),
            ],
            'deskripsi' => 'nullable|string|max:255',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($kategori->gambar) {
                Storage::disk('public')->delete($kategori->gambar);   // hapus gambar lama
            }
            $data['gambar'] = $request->file('gambar')->store('kategori', 'public');
        } else {
            unset($data['gambar']);   // tidak ada file baru = pakai gambar lama
        }

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil diperbarui.');
    }

    // DELETE: hapus kategori beserta file gambarnya
    public function destroy(Kategori $kategori)
    {
        if ($kategori->gambar) {
            Storage::disk('public')->delete($kategori->gambar);
        }
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}