@extends('layouts.admin')

@section('title', 'Quản lý Sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách Sản phẩm</h2>
    <a href="/admin/products/create" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Thêm mới</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col" style="width: 80px;">Hình</th>
                    <th scope="col">Tên sản phẩm</th>
                    <th scope="col">Danh mục</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                <tr>
                    <th scope="row">{{ $prod->id }}</th>
                    <td>
                        <img src="{{ $prod->image ?? 'https://via.placeholder.com/50' }}" alt="" class="img-thumbnail" width="50">
                    </td>
                    <td>
                        <div class="fw-bold">{{ $prod->name }}</div>
                        <small class="text-muted">{{ $prod->slug }}</small>
                    </td>
                    <td>{{ $prod->category_name ?? 'N/A' }}</td>
                    <td>
                        @if($prod->is_active)
                        <span class="badge bg-success">Hiển thị</span>
                        @else
                        <span class="badge bg-secondary">Ẩn</span>
                        @endif
                    </td>
                    <td>
                        <a href="/admin/products/edit/{{ $prod->id }}" class="btn btn-sm btn-outline-primary me-1">Sửa</a>
                        <a href="/admin/products/delete/{{ $prod->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">Chưa có sản phẩm nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection