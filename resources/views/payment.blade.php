<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Payment</title>
</head>
<body>

    <h2>Pay ₹500</h2>

    {{-- First button to create order --}}
    @if(!isset($order_id))
        <form action="{{ route('payment.store') }}" method="POST">
            @csrf
            <button type="submit">Pay Now</button>
        </form>
    @endif

    {{-- After order is created, show Razorpay checkout --}}
    
    @if(isset($order_id))
        <form action="{{ route('payment.success') }}" method="POST">
            @csrf

            <script
                src="https://checkout.razorpay.com/v1/checkout.js"
                data-key="{{ env('RAZORPAY_KEY') }}"
                data-amount="{{ $amount }}"
                data-currency="INR"
                data-order_id="{{ $order_id }}"
                data-buttontext="Pay 500 INR"
                data-name="My Laravel Shop"
                data-description="Test Payment"
                data-prefill.name="Customer"
                data-theme.color="#3399cc">
            </script>
        </form>
    @endif

</body>
</html>