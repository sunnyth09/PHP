@extends('layouts.admin')

@section('title', 'Quản lý Người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách Người dùng</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Họ tên</th>
                    <th scope="col">Email</th>
                    <th scope="col">Vai trò</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <th scope="row">{{ $user->id }}</th>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                        <span class="badge bg-danger">Admin</span>
                        @else
                        <span class="badge bg-info text-dark">User</span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                        <span class="badge bg-success">Hoạt động</span>
                        @else
                        <span class="badge bg-secondary">Bị khóa</span>
                        @endif
                    </td>
                    <td>
                        <a href="/admin/users/edit/{{ $user->id }}" class="btn btn-sm btn-primary me-1">Sửa</a>

                        @if($user->role !== 'admin')
                        <a href="/admin/users/delete/{{ $user->id }}" class="btn btn-sm btn-danger me-1" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');">
                            Xóa
                        </a>
                        @endif

                        @if($user->email !== 'admin@example.com' && $user->id !== $_SESSION['user']->id)
                        <a href="/admin/users/toggle/{{ $user->id }}" class="btn btn-sm {{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                            {!! $user->is_active ? 'Khóa' : 'Mở' !!}
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">Chưa có user nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection