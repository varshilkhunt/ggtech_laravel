<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2>GGTech Invoice</h2>

<p>
    <strong>Order ID:</strong> #{{ $order->id }} <br>
    <strong>Date:</strong> {{ $order->created_at->format('d M Y') }}
</p>

<h4>Shipping Address</h4>

<p>
    {{ $order->full_name }} <br>
    {{ $order->address }} <br>
    {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }} <br>
    Phone: {{ $order->phone }}
</p>

<h4>Items</h4>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>₹{{ number_format($item->price,2) }}</td>
            <td>₹{{ number_format($item->price * $item->quantity,2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3 style="text-align:right;">
    Grand Total: ₹{{ number_format($order->total_amount,2) }}
</h3>

</body>
</html>
