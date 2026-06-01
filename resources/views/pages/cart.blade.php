@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-dark"><i class="fa-solid fa-shopping-basket text-warning me-2"></i>Keranjang Belanja</h2>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3 mb-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1">MacBook Air M1 2020 8/256GB Space Grey</h5>
                    <p class="text-muted small mb-0">Kondisi: Sangat Baik</p>
                </div>
                <div class="text-end">
                    <span class="text-muted small d-block">Harga Satuan</span>
                    <span class="fw-bold text-danger">Rp 10.500.000</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Qty:</span>
                    <input type="number" class="form-control form-control-sm text-center" value="1" style="width: 60px;" readonly>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 bg-white">
            <h5 class="fw-bold text-dark mb-3">Ringkasan Belanja</h5>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Total Harga (1 Barang)</span>
                <span class="text-dark fw-semibold">Rp 10.500.000</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
                <span class="fw-bold text-dark">Total Bayar</span>
                <span class="fw-bold text-danger fs-5">Rp 10.500.000</span>
            </div>

            <button type="button" class="btn btn-warning w-100 fw-bold py-2" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                <i class="fa-solid fa-wallet me-2"></i>Proses Pembayaran
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="checkoutModalLabel"><i class="fa-solid fa-receipt text-warning me-2"></i>Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-close="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="text-muted mb-3">Total tagihan yang harus dibayar:</div>
                <h3 class="fw-bold text-danger mb-4">Rp 10.500.000</h3>

                <div class="card bg-light border-0 p-3 mb-4 text-start">
                    <div class="small text-muted mb-1"><i class="fa-solid fa-circle-info me-1"></i> Informasi Simulasi:</div>
                    <div class="small text-dark">Mengklik tombol di bawah ini akan memicu sistem untuk membuat record transaksi di database dan mengurangi stok produk secara real-time.</div>
                </div>

                <form action="{{ url('/checkout') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="4">
                    <input type="hidden" name="quantity" value="1">

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary w-50 fw-bold" data-bs-close="modal">Batal</button>
                        <button type="submit" class="btn btn-warning w-50 fw-bold">Bayar Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
