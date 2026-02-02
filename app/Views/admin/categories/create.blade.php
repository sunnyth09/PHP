@extends('layouts.admin')

@section('title', 'Thêm danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Thêm Danh mục mới</h2>
    <a href="/admin/categories" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="/admin/categories/store" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Tên danh mục</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="Nhập tên danh mục...">
            </div>
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save me-2"></i>Lưu lại</button>
        </form>
    </div>
</div>
@endsection