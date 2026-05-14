
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Generated: {{ now()->format('Y-m-d H:i:s') }}</p>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $fruits->count() }}</div>
            <div>Total Fruits</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $totalQuantity }}</div>
            <div>Total Quantity</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">${{ number_format($totalValue, 2) }}</div>
            <div>Total Value</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Variety</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fruits as $fruit)
            <tr>
                <td>{{ $fruit->id }}</td>
                <td>{{ $fruit->name }}</td>
                <td>{{ $fruit->variety }}</td>
                <td>{{ $fruit->quantity }}</td>
                <td>${{ number_format($fruit->price, 2) }}</td>
                <td>${{ number_format($fruit->quantity * $fruit->price, 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3"><strong>Totals:</strong></td>
                <td><strong>{{ $totalQuantity }}</strong></td>
                <td></td>
                <td><strong>${{ number_format($totalValue, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>