@extends('layouts.admin')

@section('title', 'Chỉnh sửa Thương hiệu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Chỉnh sửa Thương hiệu</h2>
    <a href="/admin/brands" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="/admin/brands/update/{{ $brand->id }}" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Tên thương hiệu</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $brand->name }}" required>
            </div>
            <div class="mb-3">
                <label for="slug" class="form-label">Slug</label>
                <input type="text" class="form-control" id="slug" name="slug" value="{{ $brand->slug }}" required>
            </div>
            <div class="mb-3">
                <label for="logo" class="form-label">Logo</label>
                @if($brand->logo)
                <div class="mb-2">
                    <img src="{{ $brand->logo }}" alt="" width="100">
                </div>
                @endif
                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-2"></i>Cập nhật</button>
        </form>
    </div>
</div>
@endsection