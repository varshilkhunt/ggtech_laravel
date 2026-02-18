<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
body { background: #f4f6f8; }
.checkout-box {
    max-width: 1100px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 12px rgba(0,0,0,.1);
}
.grand-total {
    font-size: 20px;
    font-weight: 700;
    text-align: right;
    margin-top: 20px;
}
.section-title {
    border-bottom: 2px solid #eee;
    padding-bottom: 8px;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="checkout-box">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3>Checkout</h3>
@auth
<span class="text-muted">Hello, {{ auth()->user()->name }}</span>
@endauth
</div>

@if(empty($products))
<div class="alert alert-warning">
Your cart is empty.
<a href="{{ route('dashboard') }}">Continue shopping</a>
</div>
@else

<form action="{{ route('order.store') }}" method="POST">
@csrf

<!-- ================= SHIPPING DETAILS ================= -->

<h5 class="section-title">Shipping Details</h5>

<div class="row g-3">

<div class="col-md-6">
<input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
</div>

<div class="col-md-6">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="col-md-6">
<input type="text" name="phone" class="form-control" placeholder="Phone" required>
</div>

<div class="col-md-6">
<input type="text" name="city" class="form-control" placeholder="City" required>
</div>

<div class="col-md-12">
<input type="text" name="address" class="form-control" placeholder="Address" required>
</div>

<div class="col-md-6">
<input type="text" name="state" class="form-control" placeholder="State" required>
</div>

<div class="col-md-6">
<input type="text" name="pincode" class="form-control" placeholder="Pincode" required>
</div>

</div>

<!-- ================= ORDER SUMMARY ================= -->

<div class="mt-5">
<h5 class="section-title">Order Summary</h5>

<table id="checkoutTable" class="table table-striped table-hover">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>
</thead>

<tbody>
@php $i=1; $grandTotal=0; @endphp

@foreach($products as $product)

@php
$total = $product['price'] * $product['qty'];
$grandTotal += $total;
@endphp

<tr>
<td>{{ $i++ }}</td>
<td>{{ $product['name'] }}</td>
<td>₹ {{ number_format($product['price'],2) }}</td>
<td>{{ $product['qty'] }}</td>
<td>₹ {{ number_format($total,2) }}</td>
</tr>

@endforeach
</tbody>
</table>

<div class="grand-total">
Grand Total: ₹ {{ number_format($grandTotal,2) }}
</div>

</div>

<!-- ================= BUTTONS ================= -->

<div class="mt-4 d-flex justify-content-between">

<a href="{{ route('cart') }}" class="btn btn-outline-secondary">
← Back to Cart
</a>

<button type="submit" class="btn btn-success px-5" id="placeOrderBtn">
    Place Order
</button>

</div>

</form>
@endif

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>



<script>
document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('placeOrderBtn').disabled = true;
});
</script>
<script>
$(document).ready(function () {

@if(!empty($products))
$('#checkoutTable').DataTable({
    paging:true,
    searching:true,
    ordering:true,
    info:true,
    pageLength:5
});
@endif

});
</script>

</body>
</html>
