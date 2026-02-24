<!DOCTYPE html>
<html>
<head>
    <title>Transfer Details - PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .grand-total {
            font-weight: bold;
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Transfer Details</h1>
    <table>
        <tr>
            <th>Transfer ID</th>
            <td>{{ $transfer->id }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $transfer->date }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $transfer->status }}</td>
        </tr>
        <tr>
            <th>Notes</th>
            <td>{{ $transfer->note }}</td>
        </tr>
    </table>

    <h2>From Warehouse</h2>
    <table>
        <tr>
            <th>Warehouse Name</th>
            <td>{{ $transfer->fromWarehouse->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Warehouse ID</th>
            <td>{{ $transfer->fromWarehouse->id ?? 'N/A' }}</td>
        </tr>
    </table>

    <h2>To Warehouse</h2>
    <table>
        <tr>
            <th>Warehouse Name</th>
            <td>{{ $transfer->toWarehouse->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Warehouse ID</th>
            <td>{{ $transfer->toWarehouse->id ?? 'N/A' }}</td>
        </tr>
    </table>

    <h2>Products</h2>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Net Unit Cost</th>
                <th>Discount</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grandTotal = 0; // Initialize grand total
            @endphp
            @foreach ($transfer->transferItems as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->net_unit_cost, 2) }}</td>
                    <td>{{ number_format($item->discount, 2) }}</td>
                    <td>{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @php
                    $grandTotal += $item->subtotal; // Add to grand total
                @endphp
            @endforeach
            <!-- Grand Total Row -->
            <tr class="grand-total">
                <td colspan="4" style="text-align: right;"><strong>Grand Total</strong></td>
                <td><strong>{{ number_format($grandTotal, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>