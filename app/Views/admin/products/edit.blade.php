@extends('layouts.admin')

@section('title', 'Chỉnh sửa sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Chỉnh sửa Sản phẩm: {{ $product->name }}</h2>
    <a href="/admin/products" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<form action="/admin/products/update/{{ $product->id }}" method="POST" enctype="multipart/form-data">
    <div class="row">
        <!-- Thông tin chung -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Thông tin chung</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả ngắn</label>
                        <textarea class="form-control" name="description" rows="3">{{ $product->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nội dung chi tiết</label>
                        <textarea class="form-control" name="content" rows="6">{{ $product->content }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Biến thể sản phẩm -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Biến thể sản phẩm (Variant)</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-variant">
                        <i class="fa-solid fa-plus me-1"></i>Thêm biến thể
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle" id="variant-table">
                            <thead class="bg-light">
                                <tr>
                                    <th width="15%">Màu sắc</th>
                                    <th width="15%">Kích thước</th>
                                    <th width="20%">Giá (VNĐ)</th>
                                    <th width="15%">Tồn kho</th>
                                    <th width="25%">SKU (Mã kho)</th>
                                    <th width="10%">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($variants as $index => $var)
                                <tr class="variant-item">
                                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $var->id }}">
                                    <td><input type="text" name="variants[{{ $index }}][color]" value="{{ $var->color }}" class="form-control form-control-sm" required></td>
                                    <td><input type="text" name="variants[{{ $index }}][size]" value="{{ $var->size }}" class="form-control form-control-sm" required></td>
                                    <td><input type="number" name="variants[{{ $index }}][price]" value="{{ $var->price }}" class="form-control form-control-sm" required min="0"></td>
                                    <td><input type="number" name="variants[{{ $index }}][stock]" value="{{ $var->stock_quantity }}" class="form-control form-control-sm" required min="0"></td>
                                    <td><input type="text" name="variants[{{ $index }}][sku]" value="{{ $var->sku }}" class="form-control form-control-sm"></td>
                                    <td><button type="button" class="btn btn-sm btn-danger remove-variant"><i class="fa-solid fa-trash"></i></button></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar phải -->
        <div class="col-md-4">
            <!-- Phân loại -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Phân loại</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select class="form-select" name="category_id">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($categories as $cate)
                            <option value="{{ $cate->id }}" {{ $product->category_id == $cate->id ? 'selected' : '' }}>{{ $cate->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Thương hiệu</label>
                        <select class="form-select" name="brand_id">
                            <option value="">-- Chọn thương hiệu --</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ $product->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Hiển thị sản phẩm</label>
                    </div>
                </div>
            </div>

            <!-- Thư viện ảnh -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Thư viện ảnh</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Thêm ảnh mới</label>
                        <input class="form-control" type="file" name="gallery[]" multiple accept="image/*">
                    </div>
                    @if(count($galleries) > 0)
                    <hr>
                    <h6>Ảnh hiện tại (Chọn để xóa):</h6>
                    <div class="row g-2">
                        @foreach($galleries as $img)
                        <div class="col-4 position-relative">
                            <img src="{{ $img->image_path }}" class="img-thumbnail w-100" style="height: 80px; object-fit: cover;">
                            <a href="/admin/products/gallery/delete/{{ $img->id }}"
                                class="position-absolute top-0 end-0 btn btn-sm btn-danger p-0 d-flex align-items-center justify-content-center"
                                style="width: 20px; height: 20px; border-radius: 50%; transform: translate(30%, -30%);"
                                onclick="return confirm('Bạn có chắc muốn xóa ảnh này?')">
                                <i class="fa-solid fa-times" style="font-size: 12px;"></i>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-save me-2"></i>Cập nhật</button>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let variantIndex = parseInt("{{ count($variants) }}"); // Start from current count
        const variantTable = document.querySelector('#variant-table tbody');
        const addBtn = document.getElementById('add-variant');

        addBtn.addEventListener('click', function() {
            const tr = document.createElement('tr');
            tr.className = 'variant-item';
            tr.innerHTML = `
                <input type="hidden" name="variants[${variantIndex}][id]" value="">
                <td><input type="text" name="variants[${variantIndex}][color]" class="form-control form-control-sm" placeholder="Màu" required></td>
                <td><input type="text" name="variants[${variantIndex}][size]" class="form-control form-control-sm" placeholder="Size" required></td>
                <td><input type="number" name="variants[${variantIndex}][price]" class="form-control form-control-sm" placeholder="0" required></td>
                <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm" placeholder="0" required></td>
                <td><input type="text" name="variants[${variantIndex}][sku]" class="form-control form-control-sm" placeholder="Mã kho"></td>
                <td><button type="button" class="btn btn-sm btn-danger remove-variant"><i class="fa-solid fa-trash"></i></button></td>
            `;
            variantTable.appendChild(tr);
            variantIndex++;
        });

        variantTable.addEventListener('click', function(e) {
            if (e.target.closest('.remove-variant')) {
                const tr = e.target.closest('tr');
                // Allow removing even if it's the last one in Edit mode, or restrict as needed
                tr.remove();
            }
        });
    });
</script>
@endsection