@extends('layouts.admin')

@section('title', 'Thêm thương hiệu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Thêm Thương hiệu mới</h2>
    <a href="/admin/brands" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="/admin/brands/store" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Tên thương hiệu</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="Nhập tên thương hiệu...">
            </div>
            <div class="mb-3">
                <label for="logo" class="form-label">Logo</label>
                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
            </div>
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save me-2"></i>Lưu lại</button>
        </form>
    </div>
</div>
@endsection