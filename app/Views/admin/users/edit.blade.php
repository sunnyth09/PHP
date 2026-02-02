@extends('layouts.admin')

@section('title', 'Chỉnh sửa Người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Chỉnh sửa Người dùng: {{ $user->name }}</h2>
    <a href="/admin/users" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/admin/users/update/{{ $user->id }}" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" class="form-control" name="password" placeholder="Để trống nếu không muốn đổi mật khẩu">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vai trò</label>
                    <select class="form-select" name="role">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ $user->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Kích hoạt tài khoản</label>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save me-2"></i>Cập nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection