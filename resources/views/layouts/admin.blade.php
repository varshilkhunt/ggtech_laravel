<!DOCTYPE html>
<html>
<head>
    <title>GGtech Admin</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: #111827;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            margin: 0 0 20px 0;
            text-align: center;
        }
        .sidebar a {
            display: block;
            color: #d1d5db;
            text-decoration: none;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #d9ffdf95;
            color: #fff;
        }
        .content {
            flex: 1;
            padding: 20px;
            background: #f3f4f6;
        }
       .topbar {
    background: white;
    padding: 10px 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid #ddd;
    display: flex;
    align-items: center;
}

    </style>
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">   
        <h2>GGtech</h2>

        <a href="{{ route('categories.index') }}">📁 Categories</a>
        <a href="{{ route('products.index') }}">📦 Products</a>
        <a href="{{ route('admin.orders') }}">🛒 Orders</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="topbar">
            <strong>GGtech Admin Panel</strong>

            <div style="margin-left:auto; display:flex; align-items:center; gap:15px;">
                <span>👤 {{ Auth::guard('admin')->user()->name }}</span>

                <a href="{{ route('admin.logout') }}"
                style="
                    background:#ef4444;
                    color:white;
                    padding:6px 14px;
                    border-radius:6px;
                    text-decoration:none;
                    font-weight:bold;
                ">
                    Logout
                </a>
            </div>
        </div>





        @yield('content')
    </div>

</div>

</body>
</html>
