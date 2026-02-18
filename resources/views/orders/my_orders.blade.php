@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2 class="mb-4 text-center">My Orders</h2>

    @if($orders->count() > 0)

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table id="myOrdersTable"
                       class="table table-striped table-hover align-middle text-center">

                    <thead class="table-dark">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->full_name }}</td>
                            <td class="fw-bold text-end">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>
                            @php
                                $status = strtolower(trim($order->status));

                                $badgeClass = match($status) {
                                    'pending' => 'bg-warning text-dark',
                                    'processing' => 'bg-info text-dark',
                                    'shipped' => 'bg-primary',
                                    'delivered' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp

                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <!-- View Button -->
                                    <button class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#orderModal{{ $order->id }}">
                                        View
                                    </button>

                                    <!-- Download Invoice Button -->
                                    @if($order->status == 'delivered')
                                        <a href="{{ route('invoice.download', $order->id) }}"
                                        class="btn btn-sm btn-success">
                                        Invoice
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            Invoice Locked
                                        </button>
                                    @endif


                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    @else
        <div class="alert alert-info text-center">
            You have not placed any orders yet.
        </div>
    @endif
</div>


{{-- ========================= --}}
{{-- ALL MODALS OUTSIDE TABLE --}}
{{-- ========================= --}}

@foreach($orders as $order)
<div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Order #{{ $order->id }}</h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3 p-3 border rounded bg-light">
                    <h6 class="fw-bold text-primary">Customer Details</h6>
                    <div><strong>Name:</strong> {{ $order->full_name }}</div>
                    <div><strong>Phone:</strong> {{ $order->phone }}</div>
                    <div><strong>Address:</strong> {{ $order->address }}</div>
                    <div><strong>Order Date:</strong>
                        {{ $order->created_at->format('d M Y h:i A') }}
                    </div>
                </div>

                <h6 class="fw-bold text-success mb-2">Order Items</h6>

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
                        Total Amount:
                        ₹{{ number_format($order->total_amount, 2) }}
                    </h5>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
@endforeach


<!-- DataTables Bootstrap 5 CSS -->
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#myOrdersTable').DataTable({
        pageLength: 5,
        responsive: true,
        order: [[4, 'desc']] // column 4 = Date column
    });
});
</script>



@endsection

