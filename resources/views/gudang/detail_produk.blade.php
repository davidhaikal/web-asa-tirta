@extends('layouts.app')

@section('content')
<div class="dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Produk</h2>
        <a href="/gudang/produk" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">ID Produk</div>
                <div class="col-sm-9">{{ $produk->id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Nama Produk</div>
                <div class="col-sm-9">{{ $produk->nama_produk }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Varian</div>
                <div class="col-sm-9">{{ $produk->variant ?? '-' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Kode Produk</div>
                <div class="col-sm-9">{{ $produk->kode_produk ?? '-' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Stok Tersedia (Kardus)</div>
                <div class="col-sm-9">
                    @php $minStok = $produk->min_stok ?? 10; @endphp
                    @if($produk->stok <= 0)
                        <span class="badge bg-secondary">{{ $produk->stok }} (Habis)</span>
                    @elseif($produk->stok <= $minStok)
                        <span class="badge bg-danger">{{ $produk->stok }} (Menipis)</span>
                    @else
                        <span class="badge bg-success">{{ $produk->stok }} (Aman)</span>
                    @endif
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Min. Stok</div>
                <div class="col-sm-9">{{ $minStok }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Harga</div>
                <div class="col-sm-9 text-success fw-bold">Rp {{ number_format($produk->harga,0,',','.') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 fw-bold text-muted">Tanggal Ditambahkan</div>
                <div class="col-sm-9">{{ $produk->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
