@extends('layouts.admin')

@section('title', 'Quản lý Thương hiệu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách Thương hiệu</h2>
    <a href="/admin/brands/create" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Thêm mới</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Logo</th>
                    <th scope="col">Tên thương hiệu</th>
                    <th scope="col">Slug</th>
                    <th scope="col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                <tr>
                    <th scope="row">{{ $brand->id }}</th>
                    <td>
                        @if($brand->logo)
                        <img src="{{ $brand->logo }}" alt="" class="img-thumbnail" width="50">
                        @else
                        <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->slug }}</td>
                    <td>
                        <a href="/admin/brands/edit/{{ $brand->id }}" class="btn btn-sm btn-outline-primary me-1">Sửa</a>
                        <a href="/admin/brands/delete/{{ $brand->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Chưa có thương hiệu nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection