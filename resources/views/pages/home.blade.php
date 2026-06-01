@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12 text-center">
        <h1 class="fw-bold text-dark">Katalog Barang Bekas</h1>
        <p class="text-muted">Temukan barang berkualitas dengan harga miring di REUSED.CO</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($products as $product)
        <div class="col">
            <div class="card h-100 shadow-sm border-0 position-relative">
                <span class="position-absolute top-0 start-0 m-2 badge bg-dark text-warning">
                    {{ $product->condition }}
                </span>

                <div class="card-body d-flex flex-column pt-5">
                    <h5 class="card-title fw-bold text-dark mb-1">{{ $product->name }}</h5>
                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 90) }}</p>

                    <div class="mt-3">
                        <div class="text-danger fw-bold fs-5 mb-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small mb-3">
                            Stok: <span class="badge bg-secondary">{{ $product->stock }}</span>
                        </div>

                        @auth
                            @if($product->stock > 0)
                                <form action="{{ url('/cart/add/' . $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">
                                        <i class="fa-solid fa-cart-plus me-1"></i> Beli Sekarang
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm w-100 fw-bold" disabled>Habis</button>
                            @endif
                        @else
                            <button class="btn btn-outline-warning btn-sm w-100 fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#authModal">
                                Login untuk Membeli
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center my-5">
            <i class="fa-solid fa-box-open text-muted fa-3x mb-3"></i>
            <p class="text-muted">Belum ada barang bekas yang dijual.</p>
        </div>
    @endforelse
</div>
@endsection
