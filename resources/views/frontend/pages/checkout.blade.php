@extends('layouts.app')
@section('title','Checkout')
@section('content')
@include('frontend.layouts.nheader')

<div class="breadcrumb_section bg_gray page-title-mini">
    <div class="container-fluid px-md-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-title">
                    <h1>{{ __('site.checkout.checkout') }}</h1>
                </div>
            </div>
            <div class="col-md-6">
                <ol class="breadcrumb justify-content-md-end">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('site.common.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('site.checkout.checkout') }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="main_content">
    <div class="section">
        <div class="container-fluid px-md-5">
            <form method="POST" action="{{ route('checkout.submit') }}" id="checkoutForm">
                @csrf
                {{-- Hidden inputs for Direct Buy Now Product --}}
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                
                @php
                    $unitPrice = $product->discount_price ?? $product->selling_price;
                @endphp

                <input type="hidden" name="amount" id="totalAmountInput" value="{{ $unitPrice + 150 }}">
                <input type="hidden" name="delivery_charge" id="deliveryChargeInput" value="150">

                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 mb-5 overflow-hidden" style="border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);">
                            
                            {{-- Card Header --}}
                            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4" style="background:#FF324D; color:#fff;">
                                <h4 class="mb-0 text-white">{{ __('site.checkout.billing_order_details') }}</h4>
                                <button type="button" onclick="window.print()" class="btn btn-light btn-sm fw-bold">
                                    <i class="ti-printer me-1"></i> Print
                                </button>
                            </div>

                            <div class="card-body p-4 p-md-5">
                                <div class="row">
                                    {{-- Billing Details --}}
                                    <div class="col-md-6 border-end pe-md-5">
                                        <div class="heading_s1 mb-4"><h4>{{ __('site.checkout.billing_details') }}</h4></div>
                                        
                                        <div class="form-group mb-3">
                                            <label class="fw-bold">{{ __('site.checkout.name') }} *</label>
                                            <input type="text" name="billing_fname" placeholder="{{ __('site.checkout.name_placeholder') }}"
                                                value="{{ old('billing_fname', auth()->user()->name ?? '') }}"
                                                class="form-control @error('billing_fname') is-invalid @enderror" required>
                                            @error('billing_fname')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Delivery Location Area Selection --}}
                                        <div class="form-group mb-3">
                                            <label class="fw-bold">{{ __('site.checkout.delivery_area') }} *</label>
                                            <select name="shipping_area" id="shippingArea" class="form-control" required>
                                                <option value="outside" selected>ঢাকার বাইরে (১৫০ টাকা)</option>
                                                <option value="inside">ঢাকার ভেতরে (১০০ টাকা)</option>
                                            </select>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">{{ __('site.checkout.address') }} *</label>
                                            <textarea name="billing_address" placeholder="{{ __('site.checkout.address_placeholder') }}" rows="3"
                                                class="form-control @error('billing_address') is-invalid @enderror" required>{{ old('billing_address', auth()->user()->address_details ?? '') }}</textarea>
                                            @error('billing_address')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">{{ __('site.checkout.phone') }} *</label>
                                            <input type="tel" name="billing_phone" placeholder="{{ __('site.checkout.phone_placeholder') }}"
                                                value="{{ old('billing_phone', auth()->user()->phone ?? '') }}"
                                                maxlength="14"
                                                oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                                class="form-control @error('billing_phone') is-invalid @enderror" required>
                                            @error('billing_phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">{{ __('site.checkout.email') }} *</label>
                                            <input type="email" name="billing_email" placeholder="example@domain.com"
                                                value="{{ old('billing_email', auth()->user()->email ?? '') }}"
                                                class="form-control @error('billing_email') is-invalid @enderror" required>
                                            @error('billing_email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="fw-bold">Country / Region *</label>
                                            <input type="text" name="country" value="Bangladesh" class="form-control bg-light" readonly>
                                        </div>
                                    </div>

                                    {{-- Order Summary + Payment Method --}}
                                    <div class="col-md-6 ps-md-5">
                                        <div class="order_review mb-4">
                                            <div class="heading_s1 mb-4"><h4>{{ __('site.checkout.your_order') }}</h4></div>
                                            <div class="table-responsive order_table">
                                                <table class="table align-middle">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('site.checkout.product') }}</th>
                                                            <th class="text-end">{{ __('site.checkout.subtotal') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    @php
                                                                        $thumbnail = $product->thumbnail ?? ($product->colors->first()->thumbnail ?? 'frontend/assets/images/no-image.png');
                                                                    @endphp
                                                                    <img src="{{ asset($thumbnail) }}" alt="{{ $product->product_name }}" width="60" class="img-thumbnail me-3" style="margin-right: 15px;">
                                                                    <span class="fw-bold">{{ $product->product_name }} <span class="text-muted fw-normal">× 1</span></span>
                                                                </div>
                                                            </td>
                                                            <td class="text-end fw-bold">৳{{ number_format($unitPrice, 2) }}</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th>{{ __('site.checkout.subtotal') }}</th>
                                                            <td class="text-end fw-bold">৳{{ number_format($unitPrice, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>{{ __('site.checkout.shipping') }}</th>
                                                            <td class="text-end fw-bold" id="shippingDisplay">৳150</td>
                                                        </tr>
                                                        <tr>
                                                            <th>{{ __('site.checkout.total') }}</th>
                                                            <td class="text-end text-danger fw-bold fs-5"><strong id="totalDisplay">৳{{ number_format($unitPrice + 150, 2) }}</strong></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>

                                        {{-- Payment Methods Selection --}}
                                        <div class="payment_method mb-4">
                                            <div class="heading_s1 mb-3"><h4>পেমেন্ট মাধ্যম নির্বাচন করুন *</h4></div>
                                            
                                            <div class="payment_options">
                                                <div class="form-check p-3 bg-light border rounded mb-2">
                                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentCod" value="cod" checked>
                                                    <label class="form-check-label fw-bold ms-2" for="paymentCod">
                                                        <i class="fas fa-truck text-danger me-2"></i> ক্যাশ অন ডেলিভারি (COD)
                                                    </label>
                                                    <p class="text-muted small mb-0 mt-1 ms-4">পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।</p>
                                                </div>

                                                <div class="form-check p-3 bg-light border rounded mb-2">
                                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentBkash" value="bkash">
                                                    <label class="form-check-label fw-bold ms-2" for="paymentBkash">
                                                        <i class="fas fa-mobile-alt text-pink me-2" style="color: #e2136e;"></i> বিকাশ (bKash)
                                                    </label>
                                                    <p class="text-muted small mb-0 mt-1 ms-4">বিকাশ পেমেন্টের ক্ষেত্রে আমাদের মার্চেন্ট অ্যাকাউন্ট বা সেন্ড মানি নির্দেশাবলী অনুসরণ করুন।</p>
                                                </div>

                                                <div class="form-check p-3 bg-light border rounded mb-3">
                                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentBank" value="bank_transfer">
                                                    <label class="form-check-label fw-bold ms-2" for="paymentBank">
                                                        <i class="fas fa-university text-primary me-2"></i> ব্যাংক ট্রান্সফার (Bank Transfer)
                                                    </label>
                                                    <p class="text-muted small mb-0 mt-1 ms-4">{{ __('site.checkout.bank_note') }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-fill-out btn-addtocart w-100 py-3">
                                            <i class="fas fa-lock me-2"></i> {{ __('site.checkout.confirm_order') }} (<span id="buttonTotalText">৳{{ number_format($unitPrice + 150, 2) }}</span>)
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript to dynamically update delivery charge & total amount --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const unitPrice = {{ $unitPrice }};
        const shippingAreaSelect = document.getElementById('shippingArea');
        const shippingDisplay = document.getElementById('shippingDisplay');
        const totalDisplay = document.getElementById('totalDisplay');
        const buttonTotalText = document.getElementById('buttonTotalText');
        const totalAmountInput = document.getElementById('totalAmountInput');
        const deliveryChargeInput = document.getElementById('deliveryChargeInput');

        function updateCharges() {
            let charge = shippingAreaSelect.value === 'inside' ? 100 : 150;
            let total = unitPrice + charge;

            shippingDisplay.textContent = '৳' + charge;
            totalDisplay.textContent = '৳' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            buttonTotalText.textContent = '৳' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            totalAmountInput.value = total;
            deliveryChargeInput.value = charge;
        }

        shippingAreaSelect.addEventListener('change', updateCharges);
        updateCharges(); // Initial call
    });
</script>

@include('frontend.layouts.footer')
@endsection