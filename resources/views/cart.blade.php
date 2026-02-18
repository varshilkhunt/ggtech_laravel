<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">GGTech</a>
        @if(auth()->check())
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger btn-md">Logout</button>
    </form>
@else
    <a href="{{ route('login') }}" class="btn btn-success btn-md">Login</a>
@endif

    </div>
</nav>


<div class="container">
    <h3 class="mb-4">Your Cart</h3>
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

     @if(empty($products))
        <div class="alert alert-info">
            Your cart is empty.
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">
            Continue Shopping
    </a>
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Image</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach($products as $product)
                            @php
                                $qty = $product['qty'];
                                $price = $product['price'];
                                $total = $price * $qty;
                                $grandTotal += $total;
                            @endphp
                            <tr data-product-id="{{ $product['id'] }}" data-unit-price="{{ $price }}">
                                <td>{{ $product['name'] }}</td>
                                <td>
                                    <img src="{{ asset('uploads/' . ($product['image'] ?? 'placeholder.png')) }}"
                                         alt="{{ $product['name'] }}"
                                         style="width:60px; height:60px; object-fit:cover;">
                                </td>
                                <td>₹ {{ number_format($price, 2) }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-secondary cart-qty-minus" data-product-id="{{ $product['id'] }}">−</button>
                                        <span class="cart-qty-value px-2" style="min-width:2rem;">{{ $qty }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary cart-qty-plus" data-product-id="{{ $product['id'] }}">+</button>
                                    </div>
                                </td>
                                <td class="cart-line-total">₹ {{ number_format($total, 2) }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-danger cart-remove-btn" data-product-id="{{ $product['id'] }}" title="Remove">Remove</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Grand Total</th>
                            <th id="cart-grand-total">₹ {{ number_format($grandTotal, 2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        Back to Shop
                    </a>

                    @if(auth()->check())
                        <a href="{{ route('checkout') }}" class="btn btn-success">
                            Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}?redirect=checkout" class="btn btn-success">
                            Login to Checkout
                        </a>
                    @endif

                </div>
            </div>
        </div>
    @endif
</div>

</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest'
        };
    
        function updateRow(productId, qty, lineTotal) {
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            if (!row) return;
            row.querySelector('.cart-qty-value').textContent = qty;
            row.querySelector('.cart-line-total').textContent = '₹ ' + Number(lineTotal).toFixed(2);
        }
    
        function setGrandTotal(grandTotal) {
            const el = document.getElementById('cart-grand-total');
            if (el) el.textContent = '₹ ' + Number(grandTotal).toFixed(2);
        }
    
        document.querySelectorAll('.cart-qty-plus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-product-id');
                fetch('{{ route("cart.increase.ajax") }}', {
                    method: 'POST',
                    headers: headers,
                    body: JSON.stringify({ product_id: id })
                })
                .then(r => r.json())
                .then(function (data) {

                    if (data.status === "login_required") {
                        window.location.href = "/login";
                        return;
                    }

                    if (data.status === "stock_limit") {
                        alert("Stock limit reached");
                        return;
                    }

                    if (data.status === "success") {
                        updateRow(id, data.qty, data.line_total);
                        setGrandTotal(data.grand_total);
                    }
                });


            });
        });
    
        document.querySelectorAll('.cart-qty-minus').forEach(function (btn) {
        btn.addEventListener('click', function () {

            const id = this.getAttribute('data-product-id');

            fetch('{{ route("cart.decrease.ajax") }}', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({ product_id: id })
            })
            .then(r => r.json())
            .then(function (data) {

                if (data.status === "login_required") {
                    window.location.href = "/login";
                    return;
                }

                if (data.status === "removed") {


                    const row = document.querySelector(`tr[data-product-id="${id}"]`);
                    if (row) row.remove();

                    // If no rows left → reload page to show empty state
                    if (document.querySelectorAll('tbody tr').length === 0) {
                        location.reload();
                    }

                } else if (data.status === "success") {
                    updateRow(id, data.qty, data.line_total);
                }


                setGrandTotal(data.grand_total);

                // Update cart icon count if you have it
                const cartCountEl = document.querySelector('.cart-count');
                if (cartCountEl) {
                    cartCountEl.textContent = data.cart_count;
                }
            });

        });
    });

        document.querySelectorAll('.cart-remove-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {

        const id = this.getAttribute('data-product-id');

        fetch('{{ route("cart.remove.ajax") }}', {
            method: 'POST',
            headers: headers,
            body: JSON.stringify({ product_id: id })
        })
        .then(r => r.json())
        .then(function (data) {

            if (!data.success) return;

            const row = document.querySelector(`tr[data-product-id="${id}"]`);
            if (row) row.remove();

            setGrandTotal(data.grand_total);

            const cartCountEl = document.querySelector('.cart-count');
            if (cartCountEl) {
                cartCountEl.textContent = data.cart_count;
            }

            // If cart becomes empty → reload to show empty message
            if (document.querySelectorAll('tbody tr').length === 0) {
                location.reload();
            }

        });
    });
});

    });
    </script>
</html>
