@extends('layouts.app')

@section('content')

<div class="dashboard-content">

    <h2>Data Produk</h2>

    {{-- FILTER --}}
    <div class="content-card mt-4">
        <div class="mb-3">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-funnel-fill text-primary"></i>
                Filter Data Produk
            </h5>
        </div>

        <form action="/gudang/produk" method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="🔍 Cari Produk...">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status Stok</option>
                        <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>Stok Aman (> 10)</option>
                        <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Stok Menipis (≤ 10)</option>
                        <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="">Urutkan: Terbaru</option>
                        <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama Produk (A - Z)</option>
                        <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Produk (Z - A)</option>
                        <option value="stok_desc" {{ request('sort') == 'stok_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                        <option value="stok_asc" {{ request('sort') == 'stok_asc' ? 'selected' : '' }}>Stok Tersedikit</option>
                        <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                        Filter
                    </button>

                    <a href="/gudang/produk" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <br>

    {{-- BOX PRODUK --}}
    <div class="produk-box">

        <div class="table-header d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Daftar Produk</h3>
            <button type="button"
                    class="tambah-btn btn"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahProduk">
                <i class="bi bi-plus-lg"></i>
                Tambah Produk
            </button>
        </div>

        {{-- TABEL PRODUK --}}
        <div class="table-responsive">
            <table class="asa-table produk-table">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Varian</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Min. Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @foreach($produk as $p)
                @php $minStok = $p->min_stok ?? 10; @endphp

                <tr>

                    <td>{{ ($produk->currentPage() - 1) * $produk->perPage() + $loop->iteration }}</td>

                    <td>{{ $p->kode_produk ?: '-' }}</td>

                    <td class="fw-semibold">{{ $p->nama_produk }}</td>

                    <td>{{ $p->variant ?: '-' }}</td>

                    <!-- Stok -->
                    <td class="text-center">{{ $p->stok }}</td>

                    <!-- Min. Stok -->
                    <td class="text-center">{{ $minStok }}</td>

                    <!-- Status -->
                    <td class="text-center">

                        @if($p->stok <= 0)
                            <span class="badge bg-secondary">
                                Habis
                            </span>
                        @elseif($p->stok <= $minStok)
                            <span class="badge bg-danger">
                                Menipis
                            </span>
                        @else
                            <span class="badge bg-success">
                                Aman
                            </span>
                        @endif

                    </td>

                    <!-- Aksi -->
                    <td class="text-center">

                        <div class="aksi-group">

                            {{-- Detail --}}
                            <a href="/gudang/produk/detail/{{ $p->id }}"
                            class="btn btn-primary btn-action"
                            title="Detail">

                                <i class="bi bi-eye-fill"></i>

                            </a>

                            {{-- Edit --}}
                            <a href="/gudang/produk/edit/{{ $p->id }}"
                            class="btn btn-warning btn-action"
                            title="Edit">

                                <i class="bi bi-pencil-fill"></i>

                            </a>

                            {{-- Hapus --}}
                            <form action="/gudang/produk/delete/{{ $p->id }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-action"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                        title="Hapus">

                                    <i class="bi bi-trash-fill"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted small">
                Menampilkan {{ $produk->firstItem() ?? 0 }}–{{ $produk->lastItem() ?? 0 }} dari {{ $produk->total() ?? 0 }} data
            </div>
            <div>
                {{ $produk->withQueryString()->links() }}
            </div>
        </div>

    </div>

</div>

{{-- MODAL TAMBAH PRODUK --}}
<div class="modal fade"
     id="modalTambahProduk"
     tabindex="-1"
     aria-labelledby="modalTambahProdukLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahProdukLabel">
                    <i class="bi bi-plus-circle text-success"></i> Tambah Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/gudang/produk/store" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Produk</label>
                        <input type="text" name="kode_produk" class="form-control" placeholder="Kode Produk" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Varian</label>
                        <input type="text" name="variant" class="form-control" placeholder="Misal: Galon 19L, Botol 600ml" list="listVarianProduk">
                        <datalist id="listVarianProduk">
                            <option value="Galon 19L">
                            <option value="Botol 600ml">
                            <option value="Botol 330ml">
                            <option value="Botol 1500ml">
                            <option value="Gelas 240ml">
                        </datalist>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Stok (Kardus)</label>
                            <input type="number" name="stok" class="form-control" placeholder="Stok" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Min. Stok</label>
                            <input type="number" name="min_stok" class="form-control" placeholder="10" min="0" value="10" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Harga Satuan" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="tambah-btn btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>

.dashboard-content{
    padding:20px;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.card h3{
    margin:0;
    font-size:28px;
}

.card p{
    color:gray;
}

.content-card{
    background:white;
    border-radius:18px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.produk-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.produk-form{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:10px;
    margin-bottom:20px;
}

.produk-form input{
    padding:12px;
    border-radius:10px;
    border:1px solid #ccc;
}

.tambah-btn{
    background:#22c55e;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    padding:10px 18px;
    display:inline-flex;
    align-items:center;
    gap:6px;
}

.tambah-btn:hover{
    background:#16a34a;
    color:white;
}

.produk-table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

.produk-table th,
.produk-table td{
    padding:12px 10px;
    border-bottom:1px solid #e5e7eb;
    vertical-align:middle;
}

.produk-table th{
    background:#f8fafc;
    font-weight:600;
    color:#334155;
    white-space:nowrap;
}

.produk-table th:first-child,
.produk-table td:first-child{
    width:52px;
    text-align:center;
}

.produk-table td:last-child,
.produk-table th:last-child{
    width:140px;
    min-width:140px;
    white-space:nowrap;
    text-align:center;
}

/* ===========================
   BUTTON AKSI
=========================== */

.aksi-group{
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:6px;
    flex-wrap:nowrap;
}

.aksi-group form{
    margin:0;
}

.btn-action{
    width:34px;
    height:34px;
    border-radius:8px;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    padding:0;
    transition:.25s ease;
}

.btn-action:hover{
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(0,0,0,.15);
}

.btn-action i{
    font-size:15px;
    line-height:1;
}

/* RESPONSIVE */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

@media (max-width: 768px) {
    .produk-form {
        grid-template-columns: 1fr;
    }
    .stats {
        grid-template-columns: 1fr;
    }
}



</style>

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modalEl = document.getElementById('modalTambahProduk');
            if (modalEl) {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        });
    </script>
@endif

@endsection