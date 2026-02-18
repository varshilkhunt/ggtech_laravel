<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container d-flex align-items-center">
        <a class="navbar-brand me-auto" href="{{ route('dashboard') }}">
            GGTech
        </a>

      
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-3">My Wishlist</h3>

    @if(!isset($wishlistItems) || $wishlistItems->isEmpty())
        <div class="alert alert-info">
            There are no products in your wishlist. Your wishlist is empty.
        </div>
    @else
        <div class="row">
            @foreach($wishlistItems as $item)
                <div class="col-md-3 mb-3 wishlist-item">
                    <div class="card h-100">

                        <img src="{{ asset('uploads/'.$item->product->image) }}"
                             class="card-img-top"
                             style="height:200px; object-fit:contain; width:100%;">

                        <div class="card-body d-flex flex-column">
                            <h6>{{ $item->product->name }}</h6>
                            <p class="fw-bold">₹ {{ $item->product->price }}</p>

                           <button class="btn btn-danger mb-2 w-100 cart-remove-btn remove-wishlist-btn" data-id="{{ $item->product_id }}">
                            Remove ❌
                            </button>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
  <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">
        ← Back to Dashboard
    </a>

</div>
    
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).on('click', '.remove-wishlist-btn', function() {

    let btn = $(this);
    let productId = btn.data('id');

    $.ajax({
        url: "{{ route('wishlist.remove') }}",
        type: "POST",
        data: { product_id: productId },

        success: function(response) {
            if (response.status === 'removed') {
                btn.closest('.wishlist-item').remove();
            }
        },
        error: function() {
            alert("Something went wrong!");
        }
    });
});
</script>

</html>
