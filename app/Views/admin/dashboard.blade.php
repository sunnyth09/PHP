@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Tổng quan</h2>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Sản phẩm</h5>
                <p class="card-text fs-2 fw-bold">120</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Đơn hàng</h5>
                <p class="card-text fs-2 fw-bold">45</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Khách hàng</h5>
                <p class="card-text fs-2 fw-bold">89</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Danh mục</h5>
                <p class="card-text fs-2 fw-bold">12</p>
            </div>
        </div>
    </div>
</div>
@endsection