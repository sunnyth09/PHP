@extends('layouts.master')

@section('title', $title)

@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-5">
            @if(count($galleries) > 0)
            <img src="{{ $galleries[0]->image_path }}" id="main-image" class="img-fluid border mb-2" alt="{{ $product->name }}">
            <div class="d-flex flex-wrap gap-2">
                @foreach($galleries as $img)
                <img src="{{ $img->image_path }}" class="img-thumbnail" style="width: 80px; height: 80px; cursor: pointer;" onclick="document.getElementById('main-image').src=this.src">
                @endforeach
            </div>
            @else
            <img src="https://placehold.co/600x600?text=No+Image" class="img-fluid border" alt="No Image">
            @endif
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-7">
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p>Danh mục: <a href="/shop?category={{ $product->category_id }}">{{ $product->category_name }}</a> | Thương hiệu: {{ $product->brand_name }} | Lượt xem: {{ $product->view_count }}</p>

            <h3 class="text-danger fw-bold" id="display-price">
                @if(count($variants) > 0)
                {{ number_format($variants[0]->price, 0, ',', '.') }} đ
                @else
                Liên hệ
                @endif
            </h3>

            <!-- Chọn biến thể -->
            <form action="/cart/add" method="POST">
                @if(count($variants) > 0)
                <div class="mt-3">
                    <label class="fw-bold">Chọn phân loại:</label>
                    <div class="mt-2">
                        @foreach($variants as $key => $var)
                        <button type="button" class="btn btn-outline-secondary btn-sm variant-btn {{ $key == 0 ? 'active' : '' }}"
                            data-id="{{ $var->id }}"
                            data-price="{{ $var->price }}"
                            data-stock="{{ $var->stock_quantity }}"
                            onclick="selectVariant(this)">
                            {{ $var->color }} / {{ $var->size }}
                        </button>
                        @endforeach
                    </div>
                    <p class="mt-2">Tồn kho: <span id="stock-display">{{ $variants[0]->stock_quantity }}</span></p>

                    <!-- Hidden Input for Selected Variant -->
                    <input type="hidden" name="variant_id" id="selected_variant_id" value="{{ $variants[0]->id }}">
                </div>
                @endif

                <hr>

                <!-- Nút mua hàng -->
                <div class="d-flex align-items-center gap-3">
                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 70px;">
                    <button type="submit" class="btn btn-dark">Thêm vào giỏ hàng</button>
                </div>
            </form>

            <div class="mt-4">
                <h5>Mô tả sản phẩm</h5>
                <p>{{ $product->description }}</p>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h4>Chi tiết sản phẩm</h4>
            <div class="border p-3 bg-light">
                {!! nl2br($product->content) !!}
            </div>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    @if(count($related) > 0)
    <div class="row mt-5">
        <h4>Sản phẩm liên quan</h4>
        @foreach($related as $rel)
        <div class="col-md-3 mb-3">
            <div class="card">
                <img src="{{ $rel->image ?? 'https://placehold.co/300x300' }}" class="card-img-top" alt="{{ $rel->name }}">
                <div class="card-body p-2 text-center">
                    <h6 class="card-title mb-1"><a href="/product/{{ $rel->slug }}" class="text-decoration-none text-dark">{{ $rel->name }}</a></h6>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<script>
    function selectVariant(btn) {
        // Read data from attributes
        const price = btn.getAttribute('data-price');
        const stock = btn.getAttribute('data-stock');
        const id = btn.getAttribute('data-id');

        // Update active class
        document.querySelectorAll('.variant-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Update Price and Stock
        const formattedPrice = new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(price);

        document.getElementById('display-price').innerText = formattedPrice.replace('₫', 'đ');
        document.getElementById('stock-display').innerText = stock;

        // Update hidden input
        document.getElementById('selected_variant_id').value = id;
    }
</script>

<style>
    /* Simple Active State for Variant Buttons */
    .variant-btn.active {
        background-color: #6c757d;
        color: white;
        border-color: #6c757d;
    }
</style>
@endsection