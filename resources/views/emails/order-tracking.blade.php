<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>আপনার অর্ডারটি পাঠানো হয়েছে</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <p>আসসালামু আলাইকুম {{ $order->name }},</p>

    <p>আপনার অর্ডারটি কনফার্ম করে কুরিয়ারে পাঠানো হয়েছে।</p>

    <p>
        <strong>অর্ডার আইডি:</strong> {{ $order->transaction_id }}<br>
        <strong>ট্র্যাকিং কোড:</strong> {{ $order->steadfast_tracking_code }}<br>
        <strong>মোট টাকা:</strong> {{ number_format($order->amount, 2) }} ৳
    </p>

    <p>
        পার্সেলটি কোথায় আছে দেখতে নিচের লিংকে ক্লিক করুন:<br>
        <a href="{{ $invoiceUrl }}">{{ $invoiceUrl }}</a>
    </p>

    <p>ধন্যবাদ,<br>{{ config('app.name') }}</p>
</body>
</html>
