<!DOCTYPE html>
<html>
<head>
    <title>Return sales Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .info-table td { border: none; vertical-align: top; }
        .summary-table { width: 100%; margin-top: 20px; }
        .summary-table td { border: none; text-align: right; font-weight: bold; padding: 5px; }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            text-align: right; /* Align all text to the right */
        }

        .summary-table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .summary-table td:first-child {
            font-weight: bold; /* Make labels bold */
        }
    </style>
</head>
<body>
    <h2>Return sales Invoice</h2>

    <table class="info-table">
        <tr>
            <td width="33%">
                <h4>Customer Info:</h4>
                <p><strong>Name:</strong> {{ $sales->customer->name }}</p>
                <p><strong>Email:</strong> {{ $sales->customer->email }}</p>
                <p><strong>Phone:</strong> {{ $sales->customer->phone }}</p>
            </td>
            <td width="33%">
                <h4>Warehouse:</h4>
                <p>{{ $sales->warehouse->name }}</p>
            </td>
            <td width="33%">
                <h4>Sales Info:</h4>
                <p><strong>Date:</strong> {{ $sales->date }}</p>
                <p><strong>Status:</strong> {{ $sales->status }}</p>
                <p><strong>Grand Total:</strong> ${{ number_format($sales->grand_total, 2) }}</p>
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
            @foreach ($sales->saleReturnItems as $key => $item)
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
            <td><strong>Total Discount:</strong> </td>
            <td>${{ number_format($sales->discount, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Shipping Cost:</strong></td>
            <td> ${{ number_format($sales->shipping, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Grand Total:</strong> </td>
            <td>${{ number_format($sales->grand_total, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Paid Amount:</strong></td>
            <td>${{ number_format($sales->paid_amount, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Due Amount:</strong></td>
            <td>${{ number_format($sales->due_amount, 2) }}</td>
        </tr>
    </table>
</body>
</html>
