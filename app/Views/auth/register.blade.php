@extends('layouts.master')

@section('title', 'Đăng ký')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header bg-success text-white text-center">
                <h3 class="font-weight-light my-2">Đăng Ký Tài Khoản</h3>
            </div>
            <div class="card-body">
                <form action="/register" method="POST">
                    <div class="form-floating mb-3">
                        <input class="form-control" name="name" type="text" placeholder="Họ và tên" required />
                        <label>Họ và tên</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" name="email" type="email" placeholder="name@example.com" required />
                        <label>Email address</label>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" name="password" type="password" placeholder="Create a password" required />
                                <label>Mật khẩu</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" name="confirm_password" type="password" placeholder="Confirm password" required />
                                <label>Nhập lại mật khẩu</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 mb-0">
                        <div class="d-grid"><button type="submit" class="btn btn-success btn-block">Tạo tài khoản</button></div>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="/login">Đã có tài khoản? Đăng nhập</a></div>
            </div>
        </div>
    </div>
</div>
@endsection