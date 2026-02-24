<!DOCTYPE html>
<html>
<head>
    <title>Return Purchase Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .info-table td { border: none; vertical-align: top; }
        .summary-table { width: 100%; margin-top: 20px; }
        .summary-table td { border: none; text-align: right; font-weight: bold; padding: 5px; }
    </style>
</head>
<body>
    <h2>Return Purchase Invoice</h2>

    <table class="info-table">
        <tr>
            <td width="33%">
                <h4>Supplier Info:</h4>
                <p><strong>Name:</strong> {{ $purchase->supplier->name }}</p>
                <p><strong>Email:</strong> {{ $purchase->supplier->email }}</p>
                <p><strong>Phone:</strong> {{ $purchase->supplier->phone }}</p>
            </td>
            <td width="33%">
                <h4>Warehouse:</h4>
                <p>{{ $purchase->warehouse->name }}</p>
            </td>
            <td width="33%">
                <h4>Purchase Info:</h4>
                <p><strong>Date:</strong> {{ $purchase->date }}</p>
                <p><strong>Status:</strong> {{ $purchase->status }}</p>
                <p><strong>Grand Total:</strong> ${{ number_format($purchase->grand_total, 2) }}</p>
            </td>
        </tr>
    </table>

    <h4>Order Summary:</h4>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Net Unit Cost</th>
                <th>Discount</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchase->purchaseItems as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->net_unit_cost, 2) }}</td>
                    <td>${{ number_format($item->discount, 2) }}</td>
                    <td>${{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Right-Aligned Summary Table -->
    <table class="summary-table">
        <tr>
            <td><strong>Total Discount:</strong> ${{ number_format($purchase->discount, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Shipping Cost:</strong> ${{ number_format($purchase->shipping, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Grand Total:</strong> ${{ number_format($purchase->grand_total, 2) }}</td>
        </tr>
    </table>
</body>
</html>
