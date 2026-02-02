@extends('layouts.admin')

@section('title', 'Chỉnh sửa Danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Chỉnh sửa Danh mục</h2>
    <a href="/admin/categories" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="/admin/categories/update/{{ $category->id }}" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Tên danh mục</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}" required>
            </div>
            <div class="mb-3">
                <label for="slug" class="form-label">Slug</label>
                <input type="text" class="form-control" id="slug" name="slug" value="{{ $category->slug }}" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-2"></i>Cập nhật</button>
        </form>
    </div>
</div>
@endsection