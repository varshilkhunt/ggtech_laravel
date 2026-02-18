<!DOCTYPE html>
<html>
<head>
    <title>GGTech Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm px-4">

    <!-- Logo -->
    <a class="navbar-brand fw-bold" style="color:#00bcd4;" href="{{ route('dashboard') }}">
        GGTech
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">

        <div class="d-flex align-items-center gap-2">

            <a href="{{ route('cart') }}" class="btn btn-outline-light btn-sm px-3">
                🛒 Cart
            </a>

            <a href="{{ route('my.orders') }}" class="btn btn-warning btn-sm px-3 fw-semibold">
                Orders
            </a>

            @auth

                <!-- Username -->
                <span class="text-light small me-2">
                    Hi, {{ auth()->user()->name }}
                </span>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm px-3">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}" class="btn btn-success btn-sm px-3 fw-semibold">
                    Login
                </a>

            @endauth

        </div>

    </div>
</nav>


<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
<style>
.navbar .btn{
    transition: all .2s ease;
}

.navbar .btn:hover{
    transform: translateY(-1px);
}

.navbar-brand{
    letter-spacing:.5px;
}
</style>