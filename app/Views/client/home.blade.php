@extends('layouts.master')

@section('title', $title)

@section('content')
<!-- Banner -->
<div class="p-5 mb-5 bg-dark text-white rounded-3 shadow-sm text-center" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://source.unsplash.com/1600x600/?fashion,store') no-repeat center center; background-size: cover;">
    <div class="container-fluid py-5">
        <h1 class="display-4 fw-bold">Bộ sưu tập Mùa Xuân 2026</h1>
        <p class="fs-4 mb-4">Khám phá phong cách thời trang mới nhất tại Ocean Store.</p>
        <a class="btn btn-outline-light btn-lg px-4" href="/shop">Mua sắm ngay</a>
    </div>
</div>

<!-- Product List -->
<div class="container" id="products">
    <h2 class="text-center mb-4 fw-bold text-uppercase">Sản phẩm nổi bật</h2>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse($products as $prod)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm product-card">
                <div class="position-relative overflow-hidden">
                    <img src="{{ $prod->image ?? 'https://placehold.co/300x300?text=No+Image' }}" class="card-img-top" alt="{{ $prod->name }}" style="height: 250px; object-fit: cover;">
                    @if(!$prod->min_price)
                    <div class="position-absolute top-0 end-0 bg-danger text-white px-2 py-1 m-2 rounded small">Hết hàng</div>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title text-truncate"><a href="/product/{{ $prod->slug }}" class="text-decoration-none text-dark">{{ $prod->name }}</a></h5>
                    <p class="card-text text-primary fw-bold">
                        @if($prod->min_price)
                        {{ number_format($prod->min_price, 0, ',', '.') }} đ
                        @if($prod->min_price != $prod->max_price)
                        - {{ number_format($prod->max_price, 0, ',', '.') }} đ
                        @endif
                        @else
                        <span class="text-muted">Liên hệ</span>
                        @endif
                    </p>
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    <a href="/product/{{ $prod->slug }}" class="btn btn-outline-dark w-100 rounded-pill">Xem chi tiết</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted fs-5">Chưa có sản phẩm nào được bày bán.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .product-card {
        transition: transform 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection