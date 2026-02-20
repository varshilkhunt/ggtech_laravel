@extends('layouts.admin')

@section('content')

<div class="container mt-4">
    <h2 class="mb-4">All Orders</h2>

        <a href="{{ route('admin.export.orders') }}" 
        class="btn btn-success mb-3">
        Export Orders (Excel)
        </a>

    <div class="table-responsive">
        <table id="ordersTable" class="table table-bordered table-striped align-middle text-center">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->full_name }}</td>
                    <td>{{ $order->phone }}</td>

                    <td>
                        <div class="items-box">
                            <span class="items-count">
                                {{ $order->items->sum('quantity') }} Items
                            </span>

                            <button class="btn btn-sm btn-view"
                                    data-bs-toggle="modal"
                                    data-bs-target="#itemsModal{{ $order->id }}">
                                View
                            </button>
                        </div>
                    </td>


                    <td class="fw-bold">
                        ₹{{ number_format($order->total_amount, 2) }}
                    </td>

                    <td>
                        <form action="{{ route('admin.order.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <select name="status" class="form-select form-select-sm status-select">

                                <option value="pending" {{ $order->status=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status=='processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status=='shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status=='delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status=='cancelled' ? 'selected' : '' }}>Cancelled</option>

                            </select>
                        </form>
                    </td>


                    <td>{{ $order->created_at->format('d M Y h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>


{{-- ========================= --}}
{{-- MODALS --}}
{{-- ========================= --}}
@foreach($orders as $order)
<div class="modal fade"
     id="itemsModal{{ $order->id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Order #{{ $order->id }} Items</h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3 p-3 border rounded bg-light text-start">
                    <h6 class="fw-bold text-primary mb-2">Customer Details</h6>

                    <div><strong>Name:</strong> {{ $order->full_name }}</div>
                    <div><strong>Phone:</strong> {{ $order->phone }}</div>
                    <div><strong>Address:</strong> {{ $order->address }}</div>

                    @if($order->email)
                        <div><strong>Email:</strong> {{ $order->email }}</div>
                    @endif

                    <div><strong>Order Date:</strong>
                        {{ $order->created_at->format('d M Y h:i A') }}
                    </div>
                </div>

                <table class="table table-bordered text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="fw-bold">
                                ₹{{ number_format($item->subtotal, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end mt-3">
                    <h5 class="fw-bold">
                        Total: ₹{{ number_format($order->total_amount, 2) }}
                    </h5>
                </div>

            </div>

        </div>
    </div>
</div>
@endforeach


{{-- ========================= --}}
{{-- CSS & SCRIPTS --}}
{{-- ========================= --}}

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables Bootstrap 5 CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap Bundle JS (VERY IMPORTANT) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
        pageLength: 5,
        responsive: true,
        order: [[6, 'desc']] // 6 = Date column
    });
});
$(document).on('change', '.status-select', function() {
    this.form.submit();
});

</script>


@endsection
<style>

    /* Items Column Styling */
.items-box{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

/* Blue pill count */
.items-count{
    background: linear-gradient(135deg,#2563eb,#3b82f6);
    color:white;
    padding:5px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    box-shadow:0 2px 6px rgba(0,0,0,.15);
}

/* Modern view button */
.btn-view{
    background:#14b8a6;
    color:white;
    border:none;
    padding:5px 14px;
    border-radius:6px;
    font-size:13px;
    font-weight:500;
    transition:all .2s ease;
}

.btn-view:hover{
    background:#0f9f8d;
    transform:translateY(-1px);
}

</style>