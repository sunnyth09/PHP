@extends('layouts.master')

@section('title', 'Đăng nhập')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="font-weight-light my-2">Đăng Nhập</h3>
            </div>
            <div class="card-body">
                <form action="/login" method="POST">
                    <div class="form-floating mb-3">
                        <input class="form-control" name="email" type="email" placeholder="name@example.com" required />
                        <label>Email address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" name="password" type="password" placeholder="Password" required />
                        <label>Password</label>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <a class="small" href="/forgot-password">Quên mật khẩu?</a>
                        <button type="submit" class="btn btn-primary">Đăng nhập</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="/register">Chưa có tài khoản? Đăng ký ngay!</a></div>
            </div>
        </div>
    </div>
</div>
@endsection