@extends('layouts.app')
@section('title', $brand->brand_name)
@section('content')

@include('frontend.layouts.nheader')

<div class="breadcrumb_section bg_gray page-title-mini">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-title">
                    <h1>{{ $brand->brand_name }}</h1>
                </div>
            </div>
            <div class="col-md-6">
                <ol class="breadcrumb justify-content-md-end">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">{{ $brand->brand_name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="main_content">
    <div class="section">
        <div class="container">
            <div class="row shop_container">
                @forelse ($products as $featur)
                    @php
                        $imgSrc = $featur->colors?->first()?->thumbnail
                                ?? $featur->thumbnail
                                ?? null;
                        if ($imgSrc && str_starts_with($imgSrc, 'public/')) {
                            $imgSrc = substr($imgSrc, 7);
                        }
                        $finalImage = $imgSrc ? asset($imgSrc) : asset('frontend/assets/images/no-image.png');
                    @endphp
                    <div class="col-md-3 col-6">
                        <div class="product_box text-center">
                            <div class="product_img">
                                <a href="{{ route('product.details', $featur->product_slug) }}">
                                    <img src="{{ $finalImage }}" alt="{{ $featur->product_name }}">
                                </a>
                            </div>
                            <div class="product_info">
                                <h6 class="product_title">
                                    <a href="{{ route('product.details', $featur->product_slug) }}">{{ $featur->product_name }}</a>
                                </h6>
                                <div class="product_price">
                                    @if ($featur->discount_price == null)
                                        <span class="price">{{ $setting->currency ?? '৳' }}{{ number_format((float) $featur->selling_price, 2) }}</span>
                                    @else
                                        <span class="price">{{ $setting->currency ?? '৳' }}{{ number_format((float) $featur->discount_price, 2) }}</span>
                                        <del>{{ $setting->currency ?? '৳' }}{{ number_format((float) $featur->selling_price, 2) }}</del>
                                        @if ((float) $featur->selling_price > 0)
                                            <div class="on_sale">
                                                <span>{{ round(((float) $featur->selling_price - (float) $featur->discount_price) / (float) $featur->selling_price * 100) }}% Off</span>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button class="btn btn-fill-out btn-radius add-to-cart flex-fill"
                                        data-id="{{ $featur->id }}"
                                        data-price="{{ $featur->discount_price ?? $featur->selling_price }}"
                                        data-qty="1">
                                        <i class="icon-basket-loaded me-1"></i> Add To Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p>এই brand-এর কোনো product এখনো নেই।</p>
                    </div>
                @endforelse
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $products->links('vendor.pagination.bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('frontend.layouts.footer')
@endsection
