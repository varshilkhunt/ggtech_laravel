<h2>Thank You for Your Order!</h2>

<p>Hi {{ $order->user->name }},</p>

<p>Your order has been placed successfully 🎉</p>

<hr>

<h4>Order Details</h4>

<p><strong>Order ID:</strong> #{{ $order->id }}</p>
<p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
<p><strong>Payment Method:</strong> {{ $order->payment_method ?? 'Online Payment' }}</p>
<p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>

<hr>

<h4>Items Ordered</h4>

<table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th align="left">Product</th>
            <th align="center">Quantity</th>
            <th align="right">Price</th>
            <th align="right">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td align="center">{{ $item->quantity }}</td>
            <td align="right">₹{{ number_format($item->price, 2) }}</td>
            <td align="right">
                ₹{{ number_format($item->price * $item->quantity, 2) }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

<p>We will process your order soon.</p>

<p>Thanks,<br><strong>GGTech Team</strong></p>

<h4>Shipping Address</h4>

<p>
To: <strong>{{ $order->full_name }}</strong><br>
    {{ $order->address }}<br>
    {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}<br>
    Phone: {{ $order->phone }}
</p>
