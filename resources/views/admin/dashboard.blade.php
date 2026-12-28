@extends('layouts.admin')
@section('title', 'Dashboard')
@section('admin_content')
@php
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
$tz = 'Asia/Dhaka';
$now = Carbon::now($tz);
$isTest = function ($o) {
    $name = strtolower(trim((string) $o->name));
    $email = strtolower(trim((string) $o->email));
    $addr = strtolower(trim((string) $o->address));
    $bank = strtolower(trim((string) $o->customer_bank_name));
    $phone = preg_replace('/\D+/', '', (string) $o->phone);
    if (str_contains($name, 'test') || str_contains($email, 'test') || str_contains($addr, 'test') || str_contains($bank, 'test')) return true;
    if (str_starts_with($name, 'rokib') || str_starts_with($email, 'rokib') || str_contains($email, 'superadmin')) return true;
    if ($phone === '01865953609' || $phone === '8801865953609') return true;
    foreach (['dummy','sdf','asdf','fake','xxx'] as $w) { if (str_contains($addr, $w) || str_contains($name, $w)) return true; }
    return false;
};
$allOrders = Order::orderByDesc('created_at')->get();
$countedStatuses = ['pending','processing','completed','delivered'];
$real = $allOrders->filter(fn($o) => in_array(strtolower((string)$o->status), $countedStatuses) && !$isTest($o));
$todayOrders = $real->filter(fn($o) => $o->created_at && $o->created_at->copy()->setTimezone($tz)->isSameDay($now));
$todaySales = $todayOrders->sum('amount');
$totalSales = $real->sum('amount');
$pendingProcessing = $real->filter(fn($o) => in_array(strtolower((string)$o->status), ['pending','processing']))->count();
$lowStock = Product::where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->get();
$chart = [];
for ($i = 29; $i >= 0; $i--) {
    $day = $now->copy()->subDays($i);
    $sum = $real->filter(fn($o) => $o->created_at && $o->created_at->copy()->setTimezone($tz)->isSameDay($day))->sum('amount');
    $chart[] = ['label' => $day->format('d M'), 'value' => (float) $sum];
}
$chartMax = max(1, max(array_column($chart, 'value')));
$recentOrders = $allOrders->take(10);
$visitors = [];
$logFile = storage_path('app/visitor-log.jsonl');
if (file_exists($logFile)) {
    foreach (file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $row = json_decode($line, true);
        if (is_array($row)) $visitors[] = $row;
    }
}
$todayVisitors = collect($visitors)->filter(fn($v) => isset($v['date']) && Carbon::parse($v['date'])->setTimezone($tz)->isSameDay($now));
$todayViews = $todayVisitors->count();
$todayUnique = $todayVisitors->pluck('ip')->unique()->count();
$recentVisitors = array_slice(array_reverse($visitors), 0, 10);
@endphp
<div class="pc-container"><div class="pc-content">
<div class="page-header"><div class="page-block"><div class="row align-items-center justify-content-between">
<div class="col-sm-auto"><div class="page-header-title"><h5 class="mb-0">Dashboard</h5></div></div>
<div class="col-sm-auto"><ul class="breadcrumb"><li class="breadcrumb-item">{{ $now->format('d M Y') }}</li></ul></div>
</div></div></div>
<div class="row">
<div class="col-md-4 col-xl"><div class="card"><div class="card-body"><h6 class="mb-2 text-muted">আজকের বিক্রি</h6><h3 class="mb-0">৳{{ number_format($todaySales) }}</h3><small>আজকের order: {{ $todayOrders->count() }}টি</small></div></div></div>
<div class="col-md-4 col-xl"><div class="card"><div class="card-body"><h6 class="mb-2 text-muted">মোট বিক্রি</h6><h3 class="mb-0">৳{{ number_format($totalSales) }}</h3><small>গণনাযোগ্য order: {{ $real->count() }}টি (TEST/Cancelled/Failed বাদ)</small></div></div></div>
<div class="col-md-4 col-xl"><div class="card"><div class="card-body"><h6 class="mb-2 text-muted">Pending + Processing</h6><h3 class="mb-0">{{ $pendingProcessing }}</h3><small>order অপেক্ষমাণ</small></div></div></div>
<div class="col-md-4 col-xl"><div class="card"><div class="card-body"><h6 class="mb-2 text-muted">Low-stock product</h6><h3 class="mb-0">{{ $lowStock->count() }}</h3><small>stock ≤ 5</small></div></div></div>
<div class="col-md-4 col-xl"><div class="card"><div class="card-body"><h6 class="mb-2 text-muted">আজকের visitor</h6><h3 class="mb-0">{{ $todayViews }}</h3><small>view · {{ $todayUnique }} জন visitor (unique IP)</small></div></div></div>
</div>
<div class="row">
<div class="col-xl-8"><div class="card"><div class="card-header"><h5>শেষ ৩০ দিনের বিক্রি</h5></div><div class="card-body">
<div style="display:flex;align-items:flex-end;gap:3px;height:180px;border-bottom:1px solid #ddd">
@foreach($chart as $point)
<div title="{{ $point['label'] }}: ৳{{ number_format($point['value']) }}" style="flex:1;background:#4680ff;min-height:2px;height:{{ max(1, round($point['value'] / $chartMax * 100)) }}%"></div>
@endforeach
</div>
<div class="d-flex justify-content-between text-muted mt-2"><small>{{ $chart[0]['label'] }}</small><small>{{ $chart[29]['label'] }}</small></div>
</div></div></div>
<div class="col-xl-4"><div class="card"><div class="card-header"><h5>Low-stock তালিকা</h5></div><div class="card-body">
@forelse($lowStock->take(15) as $p)
<div class="d-flex justify-content-between py-1 border-bottom"><span>{{ $p->product_name }}</span><strong class="text-danger">{{ $p->stock_quantity }}</strong></div>
@empty
<p class="text-muted mb-0">কোনো low-stock product নেই।</p>
@endforelse
</div></div></div>
</div>
<div class="row">
<div class="col-xl-8"><div class="card"><div class="card-header"><h5>Recent orders</h5></div><div class="card-body table-responsive">
<table class="table table-hover mb-0"><thead><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead><tbody>
@forelse($recentOrders as $o)
<tr><td>#{{ $o->id }}</td><td>{{ $o->name }} @if($isTest($o))<span class="badge bg-warning text-dark">TEST</span>@endif</td><td>৳{{ number_format($o->amount) }}</td><td>{{ ucfirst($o->status) }}</td><td>{{ $o->created_at ? $o->created_at->copy()->setTimezone($tz)->format('d M Y, h:i A') : '' }}</td></tr>
@empty
<tr><td colspan="5" class="text-muted">কোনো order নেই।</td></tr>
@endforelse
</tbody></table></div></div></div>
<div class="col-xl-4"><div class="card"><div class="card-header"><h5>Recent visitors</h5></div><div class="card-body">
@forelse($recentVisitors as $v)
<div class="py-1 border-bottom"><strong>{{ $v['ip'] ?? '' }}</strong><br><small class="text-muted">{{ $v['page'] ?? '' }} · {{ isset($v['date']) ? Carbon::parse($v['date'])->setTimezone($tz)->format('d M Y, h:i A') : '' }}</small></div>
@empty
<p class="text-muted mb-0">এখনো visitor log নেই। Frontend-এ visit হলে এখানে IP দেখা যাবে।</p>
@endforelse
</div></div></div>
</div>
</div></div>
@endsection
