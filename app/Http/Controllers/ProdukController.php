<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Tampilkan semua produk
    public function index(Request $request)
    {
        $query = Produk::query();

        // Filter Pencarian (Nama Produk, Kode Produk, atau Varian)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kode_produk', 'like', "%{$search}%")
                  ->orWhere('variant', 'like', "%{$search}%");
            });
        }

        // Filter Status Stok
        if ($request->filled('status')) {
            if ($request->status === 'menipis') {
                $query->whereRaw('stok > 0 AND stok <= COALESCE(min_stok, 10)');
            } elseif ($request->status === 'habis') {
                $query->where('stok', '<=', 0);
            } elseif ($request->status === 'aman') {
                $query->whereRaw('stok > COALESCE(min_stok, 10)');
            }
        }

        // Filter Pengurutan (Sorting)
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'nama_asc':
                    $query->orderBy('nama_produk', 'asc');
                    break;
                case 'nama_desc':
                    $query->orderBy('nama_produk', 'desc');
                    break;
                case 'stok_asc':
                    $query->orderBy('stok', 'asc');
                    break;
                case 'stok_desc':
                    $query->orderBy('stok', 'desc');
                    break;
                case 'harga_asc':
                    $query->orderBy('harga', 'asc');
                    break;
                case 'harga_desc':
                    $query->orderBy('harga', 'desc');
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $produk = $query->paginate(10)->withQueryString();
        $search = $request->search;

        return view(
            'gudang.produk',
            compact('produk', 'search')
        );
    }

    // Tampilkan detail produk
    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('gudang.detail_produk', compact('produk'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required',
            'variant' => 'nullable|string|max:255',
            'min_stok' => 'nullable|integer|min:0',
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'variant' => $request->variant ?: null,
            'kode_produk' => $request->kode_produk,
            'harga' => $request->harga,
            'stok' => $request->stok ?? 0,
            'min_stok' => $request->filled('min_stok') ? (int) $request->min_stok : 10,
        ]);

        return redirect('/gudang/produk');
    }

    // Edit produk
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('gudang.edit_produk', compact('produk'));
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required',
            'variant' => 'nullable|string|max:255',
            'min_stok' => 'nullable|integer|min:0',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'variant' => $request->variant ?: null,
            'kode_produk' => $request->kode_produk,
            'stok' => $request->stok ?? $produk->stok,
            'min_stok' => $request->filled('min_stok') ? (int) $request->min_stok : ($produk->min_stok ?? 10),
            'harga' => $request->harga,
        ]);
        return redirect('/gudang/produk');
    }

    // Hapus produk
    public function destroy($id)
    {
        Produk::destroy($id);

        return redirect('/gudang/produk');
    }
}