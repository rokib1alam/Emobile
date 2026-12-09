<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'amount',
        'currency',
        'transaction_id',
        'status',
        'payment_method',
        'payment_status',
        'bkash_payment_id',
        'bank_trx_id',
        'customer_bank_name',
        'ipn_response',
        'steadfast_consignment_id',
        'steadfast_tracking_code'
    ];

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // কাস্টমারের WhatsApp-এ ট্র্যাকিং মেসেজ পাঠানোর লিংক (টোকেন লাগে না, wa.me)
    public function whatsappTrackingUrl()
    {
        $phone = preg_replace('/\D+/', '', (string) $this->phone);

        if (str_starts_with($phone, '880')) {
            // আগেই 880 আছে
        } elseif (str_starts_with($phone, '0')) {
            $phone = '880' . substr($phone, 1);
        } elseif (strlen($phone) === 10 && str_starts_with($phone, '1')) {
            $phone = '880' . $phone;
        }

        $message = 'আসসালামু আলাইকুম, আপনার অর্ডারটি কনফার্ম হয়েছে। অর্ডার: ' . $this->transaction_id
            . '। ট্র্যাকিং কোড: ' . $this->steadfast_tracking_code
            . '। ট্র্যাক করুন: ' . route('order.invoice', $this->transaction_id)
            . ' — ' . config('app.name');

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }

}
