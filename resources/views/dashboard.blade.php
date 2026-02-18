<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-light" data-logged-in="{{ auth()->check() ? '1' : '0' }}">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center">
            <a class="navbar-brand fw-bold" style="color:#00bcd4;" href="{{ route('dashboard') }}">GGTech</a>
            <a class="nav-link ms-3 text-white" href="{{ route('my.orders') }}">My Orders</a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('cart') }}" class="btn btn-outline-light">
                Cart (<span class="cart-count">{{ $cartCount ?? 0 }}</span>)
            </a>

            <a href="{{ route('wishlist') }}" class="btn btn-outline-light">
                Wishlist
            </a>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-md">Logout</button>
                </form>

            @else
                <a href="{{ route('login') }}" class="btn btn-success btn-md">Login</a>
            @endauth
        </div>

    </div>
</nav>


<div class="container">

    <h3 class="mb-4">All Products</h3>

    <!-- FILTER -->
    <form method="GET" action="{{ route('dashboard') }}" id="filterForm"
          class="filter-box shadow-sm mb-4 p-3 rounded">

        <div class="row g-2 align-items-center">

            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search products..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary">
                    Apply Filters
                </button>
            </div>

        </div>
    </form>


    <!-- PRODUCT CONTAINER -->
    <div id="product-container">

        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm position-relative">

                        <!-- Wishlist -->
                        <button type="button"
                                class="wishlist-icon {{ in_array($product->id, $wishlistProductIds ?? []) ? 'active' : '' }}"
                                data-id="{{ $product->id }}">
                        </button>

                        <img src="{{ asset('uploads/' . $product->image) }}"
                             class="card-img-top bg-light"
                             style="height:200px; object-fit:contain;">

                        <div class="card-body d-flex flex-column">
                            <h6>{{ $product->name }}</h6>
                            <p class="fw-bold">₹ {{ $product->price }}</p>

                            <div class="mt-auto">

                                @if(in_array($product->id, $cartProductIds ?? []))
                                    <button class="btn btn-danger mb-2 w-100 cart-remove-btn"
                                            data-id="{{ $product->id }}">
                                        Remove from Cart
                                    </button>
                                @else
                                    <button class="btn btn-primary mb-2 w-100 cart-add-btn"
                                            data-id="{{ $product->id }}">
                                        Add to Cart
                                    </button>
                                @endif

                               @if($product->stock > 0)
                                    <button class="btn btn-success w-100 buy-now-btn"
                                            data-id="{{ $product->id }}">
                                        Buy Now
                                    </button>
                                @else
                                    <button class="btn btn-secondary w-100" disabled>
                                        Out of Stock
                                    </button>
                                @endif




                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

// CSRF
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


/* =========================
   FILTER AJAX
========================= */
$('#filterForm').on('submit', function(e) {
    e.preventDefault();

    let url = $(this).attr('action') + '?' + $(this).serialize();

    history.pushState(null, '', url);

    // Fade effect start
    $('#product-container').css('opacity', '0.5');

    $.get(url, function(response) {
        let newHtml = $(response).find('#product-container').html();
        $('#product-container').html(newHtml);

        // Fade effect end
        $('#product-container').css('opacity', '1');
    });
});




/* =========================
   PAGINATION AJAX
========================= */
$(document).on('click', '#product-container .pagination a', function(e) {
    e.preventDefault();

    let url = $(this).attr('href');
    let formData = $('#filterForm').serialize();

    // Fade effect start
    $('#product-container').css('opacity', '0.5');

    $.get(url + '&' + formData, function(response) {
        let newHtml = $(response).find('#product-container').html();
        $('#product-container').html(newHtml);

        // Fade effect end
        $('#product-container').css('opacity', '1');
    });
});




/* =========================
   CART ADD
========================= */
$(document).on('click', '.cart-add-btn', function() {

    let btn = $(this);

    $.post("{{ route('cart.add.ajax') }}",
        { product_id: btn.data('id') },
        function(response) {

            if (response.status === 'login_required') {
                window.location.href = "{{ route('login') }}";
                return;
            }

            if (response.status === 'out_of_stock') {
                alert("Out of Stock");
                return;
            }

            btn.removeClass('cart-add-btn btn-primary')
               .addClass('cart-remove-btn btn-danger')
               .text("Remove from Cart");

            $(".cart-count").text(response.cart_count);
        }
    );
});



/* =========================
   CART REMOVE
========================= */
$(document).on('click', '.cart-remove-btn', function() {

    let btn = $(this);

    $.post("{{ route('cart.remove.ajax') }}",
        { product_id: btn.data('id') },
        function(response) {

            if (response.status === 'login_required') {
                window.location.href = "{{ route('login') }}";
                return;
            }

            btn.removeClass('cart-remove-btn btn-danger')
               .addClass('cart-add-btn btn-primary')
               .text("Add to Cart");

            $(".cart-count").text(response.cart_count);
        }
    );
});



/* =========================
   WISHLIST
========================= */
$(document).on('click', '.wishlist-icon', function () {

    let btn = $(this);

    let url = btn.hasClass('active')
        ? "{{ route('wishlist.remove') }}"
        : "{{ route('wishlist.add') }}";

    $.post(url,
        { product_id: btn.data('id') },
        function(response) {

            if (response.status === 'login_required') {
                alert("Please login first!");
                window.location.href = "{{ route('login') }}";
                return;
            }

            btn.toggleClass('active');
        }
    );
});

/* =========================
   BUY NOW
========================= */
/* =========================
   BUY NOW
========================= */
$(document).on('click', '.buy-now-btn', function() {

    $.post("/buy-now", {
        product_id: $(this).data('id')
    })
    .done(function(response) {

        if (response.status === 'login_required') {
            window.location.href = "/login";
            return;
        }

        if (response.status === 'out_of_stock') {
            alert("Out of Stock!");
            return;
        }

        if (response.status === 'redirect') {
            window.location.href = "/checkout";
        }
    })
    .fail(function(xhr) {
        console.log(xhr.responseText);
        alert("Something went wrong");
    });
});




</script>


<style>
.filter-box{
    background:#fff;
    border:1px solid #eee;
}

.wishlist-icon {
    position:absolute;
    top:10px;
    right:10px;
    width:36px;
    height:36px;
    border-radius:50%;
    border:none;
    background:#fff;
    box-shadow:0 2px 6px rgba(0,0,0,.2);
    cursor:pointer;
    font-size:20px;
    line-height:36px;
    text-align:center;
}

.wishlist-icon::before {
    content:"♡";
}

.wishlist-icon.active {
    color:#e53935;
}

.wishlist-icon.active::before {
    content:"♥";
}
#product-container {
    transition: opacity 0.3s ease;
}

</style>

</body>
</html>
