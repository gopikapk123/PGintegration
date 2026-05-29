<!DOCTYPE html>
<html>
<head>
    <title>Orders List</title>
    <style>
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #333;
            text-align: center;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">All Orders</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment ID</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>${{ $order->amount }}</td>
                <td style="color: {{ $order->status == 'paid' ? 'green' : 'red' }}">
                    {{ ucfirst($order->status) }}
                </td>
                <td>{{ $order->payment_id ?? '-' }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>


    <div class="flex justify-center items-center min-h-screen">
    <form  action="{{route('file.upload')}}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image">
        <button type="submit" value="submit">submit</button>
    </form>
   </div>

</body>
</html>