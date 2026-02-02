@extends('layouts.admin')

@section('title', 'Quản lý Danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách Danh mục</h2>
    <a href="/admin/categories/create" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Thêm mới</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tên danh mục</th>
                    <th scope="col">Slug</th>
                    <th scope="col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cate)
                <tr>
                    <th scope="row">{{ $cate->id }}</th>
                    <td>{{ $cate->name }}</td>
                    <td>{{ $cate->slug }}</td>
                    <td>
                        <a href="/admin/categories/edit/{{ $cate->id }}" class="btn btn-sm btn-outline-primary me-1">Sửa</a>
                        <a href="/admin/categories/delete/{{ $cate->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4">Chưa có danh mục nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection