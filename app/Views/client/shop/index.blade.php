@extends('layouts.master')

@section('title', $title)

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filter -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Tìm kiếm</h5>
                </div>
                <div class="card-body">
                    <form action="/shop" method="GET">
                        <!-- Preserve other filters -->
                        @if(isset($_GET['category'])) <input type="hidden" name="category" value="{{ $_GET['category'] }}"> @endif
                        @if(isset($_GET['brand'])) <input type="hidden" name="brand" value="{{ $_GET['brand'] }}"> @endif
                        @if(isset($_GET['min_price'])) <input type="hidden" name="min_price" value="{{ $_GET['min_price'] }}"> @endif
                        @if(isset($_GET['max_price'])) <input type="hidden" name="max_price" value="{{ $_GET['max_price'] }}"> @endif

                        <div class="input-group">
                            <input type="text" class="form-control" name="keyword" placeholder="Nhập tên sản phẩm..." value="{{ $_GET['keyword'] ?? '' }}">
                            <button class="btn btn-dark" type="submit"><i class="fa-solid fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Danh mục</h5>
                </div>
                <div class="list-group list-group-flush">
                    @php
                    $allCateParams = $_GET;
                    unset($allCateParams['category']);
                    @endphp
                    <a href="/shop?{{ http_build_query($allCateParams) }}" class="list-group-item list-group-item-action {{ !isset($_GET['category']) ? 'active bg-dark border-dark' : '' }}">
                        Tất cả
                    </a>
                    @foreach($categories as $cate)
                    @php $cateParams = array_merge($_GET, ['category' => $cate->id]); @endphp
                    <a href="/shop?{{ http_build_query($cateParams) }}" class="list-group-item list-group-item-action {{ (isset($_GET['category']) && $_GET['category'] == $cate->id) ? 'active bg-dark border-dark' : '' }}">
                        {{ $cate->name }}
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Thương hiệu</h5>
                </div>
                <div class="list-group list-group-flush">
                    @php
                    $allBrandParams = $_GET;
                    unset($allBrandParams['brand']);
                    @endphp
                    <a href="/shop?{{ http_build_query($allBrandParams) }}" class="list-group-item list-group-item-action {{ !isset($_GET['brand']) ? 'active bg-dark border-dark' : '' }}">
                        Tất cả
                    </a>
                    @foreach($brands as $brand)
                    @php $brandParams = array_merge($_GET, ['brand' => $brand->id]); @endphp
                    <a href="/shop?{{ http_build_query($brandParams) }}" class="list-group-item list-group-item-action {{ (isset($_GET['brand']) && $_GET['brand'] == $brand->id) ? 'active bg-dark border-dark' : '' }}">
                        {{ $brand->name }}
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Lọc theo giá</h5>
                </div>
                <div class="card-body">
                    <form action="/shop" method="GET">
                        @if(isset($_GET['keyword'])) <input type="hidden" name="keyword" value="{{ $_GET['keyword'] }}"> @endif
                        @if(isset($_GET['category'])) <input type="hidden" name="category" value="{{ $_GET['category'] }}"> @endif
                        @if(isset($_GET['brand'])) <input type="hidden" name="brand" value="{{ $_GET['brand'] }}"> @endif

                        <div class="mb-3">
                            <label class="form-label">Giá thấp nhất</label>
                            <input type="number" class="form-control" name="min_price" value="{{ $_GET['min_price'] ?? '' }}" placeholder="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Giá cao nhất</label>
                            <input type="number" class="form-control" name="max_price" value="{{ $_GET['max_price'] ?? '' }}" placeholder="10000000">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-dark">Áp dụng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <h2 class="fw-bold mb-4 text-uppercase">Danh sách sản phẩm</h2>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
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
                    <p class="text-muted fs-5">Không tìm thấy sản phẩm nào phù hợp.</p>
                </div>
                @endforelse
            </div>
        </div>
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