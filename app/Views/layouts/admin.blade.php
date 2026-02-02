<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - ASM PHP 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #fff;
            background-color: #495057;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <div class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white" style="width: 280px;">
            <a href="/admin" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                <span class="fs-4">Quản trị</span>
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="/admin" class="nav-link {{ $_SERVER['REQUEST_URI'] == '/admin' ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="/admin/categories" class="nav-link {{ strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false ? 'active' : '' }}">
                        Danh mục
                    </a>
                </li>
                <li>
                    <a href="/admin/brands" class="nav-link {{ strpos($_SERVER['REQUEST_URI'], '/admin/brands') !== false ? 'active' : '' }}">
                        Thương hiệu
                    </a>
                </li>
                <li>
                    <a href="/admin/products" class="nav-link {{ strpos($_SERVER['REQUEST_URI'], '/admin/products') !== false ? 'active' : '' }}">
                        Sản phẩm
                    </a>
                </li>
                <li>
                    <a href="/admin/users" class="nav-link {{ strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active' : '' }}">
                        Người dùng
                    </a>
                </li>
                <li>
                    <a href="/" class="nav-link">
                        Xem trang chủ
                    </a>
                </li>
            </ul>
            <hr>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=Admin" alt="" width="32" height="32" class="rounded-circle me-2">
                    <strong>Admin</strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                    <li><a class="dropdown-item" href="/logout">Đăng xuất</a></li>
                </ul>
            </div>
        </div>

        <div class="flex-grow-1 p-4 bg-light">
            @if(isset($_SESSION['success']))
            <div class="alert alert-success alert-dismissible fade show">
                {{ $_SESSION['success'] }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @php unset($_SESSION['success']); @endphp
            @endif

            @if(isset($_SESSION['error']))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $_SESSION['error'] }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @php unset($_SESSION['error']); @endphp
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>