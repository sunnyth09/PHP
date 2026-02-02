@extends('layouts.admin')

@section('title', 'Thêm sản phẩm mới')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Thêm Sản phẩm mới</h2>
    <a href="/admin/products" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<form action="/admin/products/store" method="POST" enctype="multipart/form-data">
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
                        <input type="text" class="form-control" name="name" required placeholder="Nhập tên sản phẩm...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả ngắn</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nội dung chi tiết</label>
                        <textarea class="form-control" name="content" rows="6"></textarea>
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
                                <!-- Dòng mặc định -->
                                <tr class="variant-item">
                                    <td><input type="text" name="variants[0][color]" class="form-control form-control-sm" placeholder="VD: Đỏ" required></td>
                                    <td><input type="text" name="variants[0][size]" class="form-control form-control-sm" placeholder="VD: XL" required></td>
                                    <td><input type="number" name="variants[0][price]" class="form-control form-control-sm" placeholder="0" required min="0"></td>
                                    <td><input type="number" name="variants[0][stock]" class="form-control form-control-sm" placeholder="0" required min="0"></td>
                                    <td><input type="text" name="variants[0][sku]" class="form-control form-control-sm" placeholder="AUTO"></td>
                                    <td><button type="button" class="btn btn-sm btn-danger remove-variant"><i class="fa-solid fa-trash"></i></button></td>
                                </tr>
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
                            <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Thương hiệu</label>
                        <select class="form-select" name="brand_id">
                            <option value="">-- Chọn thương hiệu --</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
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
                        <label class="form-label">Album ảnh sản phẩm (Chọn nhiều ảnh)</label>
                        <input class="form-control" type="file" name="gallery[]" multiple accept="image/*">
                        <div class="form-text">Giữ phím Ctrl để chọn nhiều ảnh.</div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-save me-2"></i>Lưu sản phẩm</button>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let variantIndex = 1;
        const variantTable = document.querySelector('#variant-table tbody');
        const addBtn = document.getElementById('add-variant');

        addBtn.addEventListener('click', function() {
            const tr = document.createElement('tr');
            tr.className = 'variant-item';
            tr.innerHTML = `
                <td><input type="text" name="variants[${variantIndex}][color]" class="form-control form-control-sm" placeholder="Màu"></td>
                <td><input type="text" name="variants[${variantIndex}][size]" class="form-control form-control-sm" placeholder="Size"></td>
                <td><input type="number" name="variants[${variantIndex}][price]" class="form-control form-control-sm" placeholder="0"></td>
                <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm" placeholder="0"></td>
                <td><input type="text" name="variants[${variantIndex}][sku]" class="form-control form-control-sm" placeholder="Mã kho"></td>
                <td><button type="button" class="btn btn-sm btn-danger remove-variant"><i class="fa-solid fa-trash"></i></button></td>
            `;
            variantTable.appendChild(tr);
            variantIndex++;
        });

        variantTable.addEventListener('click', function(e) {
            if (e.target.closest('.remove-variant')) {
                const tr = e.target.closest('tr');
                if (variantTable.querySelectorAll('tr').length > 1) {
                    tr.remove();
                } else {
                    alert('Phải có ít nhất 1 biến thể!');
                }
            }
        });
    });
</script>
@endsection