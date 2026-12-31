@extends('layouts.app')
@section('title','Home')
@section('content')

<!-- START HEADER -->
@include('frontend.layouts.nheader')
<!-- END HEADER -->
<!-- START SECTION BANNER -->
@include('frontend.layouts.slider')
<!-- END SECTION BANNER -->
<!-- START MAIN CONTENT -->
<!-- END MAIN CONTENT -->
<div class="main_content">
    <!-- START SECTION CATEGORIES -->
    <div class="section small_pb small_pt">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="heading_s4 text-center">
                        <h2>{{ __('site.home.top_categories') }}</h2>
                    </div>
                    <p class="text-center leads">{{ __('site.home.top_categories_desc') }}</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="cat_slider cat_style1 mt-4 mt-md-0 carousel_slider owl-carousel owl-theme nav_style5" 
                        data-loop="true" 
                        data-dots="false" 
                        data-nav="true" 
                        data-margin="30" 
                        data-responsive='{"0":{"items": "2"}, "480":{"items": "3"}, "576":{"items": "4"}, "768":{"items": "5"}, "991":{"items": "6"}, "1199":{"items": "7"}}'>
                        
                        @php
                            $categories = App\Models\Category::latest()->get();
                        @endphp

                        @foreach($categories as $category)
                            @php
                                
                                $imgSrc = $category->image ?? $category->category_image ?? null;

                                if ($imgSrc) {
                                   
                                    if (str_starts_with($imgSrc, 'public/')) {
                                        $imgSrc = substr($imgSrc, 7);
                                    }
                                    $finalImage = asset($imgSrc);
                                } else {
                                   
                                    $finalImage = asset('frontend/assets/images/no-image.png');
                                }
                            @endphp

                            <div class="item">
                                <div class="categories_box">
                                    <a href="{{ route('slug.handler', $category->category_slug) }}">
                                        <img src="{{ $finalImage }}" alt="{{ $category->category_name }}"/>
                                        <span>{{ $category->category_name }}</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END SECTION CATEGORIES -->
    <!-- START SECTION SHOP -->
    <div class="section small_pt pb-0">
        <div class="custom-container">
            <div class="row">
                <div class="col-xl-3 d-none d-xl-block">
                    <div class="sale-banner">
                        <a class="hover_effect1" href="#">
                            <img src="{{asset('/')}}frontend/assets/images/shop_banner_img6.png" alt="shop_banner_img6">
                        </a>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-12">
                            <div class="heading_tab_header">
                                <div class="heading_s2">
                                    <h4>{{ __('site.home.exclusive_products') }}</h4>
                                </div>
                                <div class="tab-style2" style="position: relative;">
                                    <button class="navbar-toggler" type="button" id="menuToggleBtn" style="border: none; background: transparent; cursor: pointer; padding: 5px;"> 
                                        <span class="ion-android-menu menu-icon" id="toggleIcon" style="font-size: 22px;"></span>
                                    </button>
                                    
                                    <ul class="nav nav-tabs justify-content-center justify-content-md-end" id="tabmenubar" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="featured-tab" data-bs-toggle="tab" href="#featured" role="tab" aria-controls="featured" aria-selected="true">{{ __('site.home.featured') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="most-popular-tab" data-bs-toggle="tab" href="#mostpopular" role="tab" aria-controls="mostpopular" aria-selected="false">{{ __('site.home.most_popular') }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="tab-content">
                                <!-- Featured Products Tab -->
                                <div class="tab-pane fade show active" id="featured" role="tabpanel" aria-labelledby="featured-tab">
                                    <div class="product_slider carousel_slider owl-carousel owl-theme dot_style1" data-loop="true" data-margin="20" data-responsive='{"0":{"items": "1"}, "481":{"items": "2"}, "768":{"items": "3"}, "991":{"items": "4"}}'>
                                        @foreach ($featured as $featur)
                                        {{-- Calculate Variables for Price, Color & Size --}}
                                            @php
                                                $sellingPrice = (float) $featur->selling_price;
                                                $discountPrice = $featur->discount_price ? (float) $featur->discount_price : null;
                                                $finalPrice = $discountPrice ? $discountPrice : $sellingPrice;
                                                $defaultColor = $featur->colors?->first()?->color_name ?? '';
                                                $defaultSize  = $featur->sizes?->first()?->size_name ?? '';
                                            @endphp
                                            <div class="item">
                                                <div class="product_wrap">
                                                    <span class="pr_flash bg-danger">Hot</span>
                                                    <div class="product_img">
                                                        <a href="{{ route('product.details', $featur->product_slug) }}">
                                                            @php
                                                                $featuredColor = $featur->colors->first();
                                                            @endphp
                                                            @if($featuredColor && $featuredColor->thumbnail)
                                                                <img
                                                                    src="{{ asset($featuredColor->thumbnail) }}"
                                                                    alt="{{ $featur->product_name }}"
                                                                >
                                                                <img
                                                                    class="product_hover_img"
                                                                    src="{{ asset($featuredColor->thumbnail) }}"
                                                                    alt="{{ $featur->product_name }} Hover Image"
                                                                >
                                                            @else
                                                                <img
                                                                    src="{{ asset('frontend/assets/images/no-image.png') }}"
                                                                    alt="{{ $featur->product_name }}"
                                                                >
                                                                <img
                                                                    class="product_hover_img"
                                                                    src="{{ asset('frontend/assets/images/no-image.png') }}"
                                                                    alt="{{ $featur->product_name }} Hover Image"
                                                                >
                                                            @endif
                                                        </a>
                                                        <div class="product_action_box">
                                                            <ul class="list_none pr_action_btn">
                                                                <!-- Add to Cart Action -->
                                                                <li>
                                                                    <a href="javascript:void(0)" class="add-to-cart" data-id="{{ $featur->id }}" data-price="{{ $featur->discount_price ?? $featur->selling_price }}" data-qty="1" title="{{ __('site.product.add_to_cart') }}">
                                                                        <i class="icon-basket-loaded"></i>
                                                                    </a>
                                                                </li>
                                                                <!-- Compare Action -->
                                                                <li>
                                                                    <a href="javascript:void(0)" onclick="addToCompare({{ $featur->id }})" title="{{ __('site.product.compare') }}">
                                                                        <i class="icon-shuffle"></i>
                                                                    </a>
                                                                </li>
                                                                <!-- Buy Now Action -->
                                                                <li>
                                                                    <a href="{{ route('checkout', ['product_id' => $featur->id]) }}" class="buy-now-btn" title="{{ __('site.product.buy_now') }}">
                                                                        <i class="icon-bag"></i>
                                                                    </a>
                                                                </li>
                                                                <!-- Quick View Action -->
                                                                <li>
                                                                    <a href="javascript:void(0)" id="{{$featur->id}}" class="Quickview" data-bs-toggle="modal" data-bs-target="#quickviewModal" title="{{ __('site.product.quick_view') }}">
                                                                        <i class="icon-magnifier-add"></i>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="product_info">
                                                        <h6 class="product_title"><a href="{{ route('product.details', $featur->product_slug) }}">{{ $featur->product_name }}</a></h6>
                                                        <div class="product_price">
                                                            @if ($featur->discount_price == null)
                                                                <span class="price">{{ $setting->currency }}{{ number_format((float) $featur->selling_price, 2) }}</span>
                                                            @else
                                                                <span class="price">{{ $setting->currency }}{{ number_format((float) $featur->discount_price, 2) }}</span>
                                                                <del>{{ $setting->currency }}{{ number_format((float) $featur->selling_price, 2) }}</del>
                                                                @php
                                                                    $sellingPrice = (float) $featur->selling_price;
                                                                    $discountPrice = (float) $featur->discount_price;
                                                                    $discount = round(($sellingPrice - $discountPrice) / $sellingPrice * 100);
                                                                @endphp
                                                                <br>
                                                                <div class="on_sale">
                                                                    <span>{{ $discount }}% Off</span>
                                                                </div>
                                                            @endif
                                                        </div>
                   
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <!-- Most Popular Products Tab -->
                                <div class="tab-pane fade" id="mostpopular" role="tabpanel" aria-labelledby="most-popular-tab">
                                    <div class="product_slider carousel_slider owl-carousel owl-theme dot_style1" data-loop="true" data-margin="20" data-responsive='{"0":{"items": "1"}, "481":{"items": "2"}, "768":{"items": "3"}, "991":{"items": "4"}}'>
                                        @foreach ($popular_product as $product)
                                            @php
                                                $sellingPrice = (float) $product->selling_price;
                                                $discountPrice = $product->discount_price ? (float) $product->discount_price : null;
                                                $finalPrice = $discountPrice ? $discountPrice : $sellingPrice;
                                                $defaultColor = $product->colors?->first()?->color_name ?? '';
                                                $defaultSize  = $product->sizes?->first()?->size_name ?? '';
                                                $popularColor = $product->colors?->first();
                                            @endphp
                                            <div class="item">
                                                <div class="product_wrap">
                                                    <div class="product_img">
                                                        <a href="{{ route('product.details', $product->product_slug) }}">
                                                            @if($popularColor && $popularColor->thumbnail)
                                                                <img src="{{ asset($popularColor->thumbnail) }}" alt="{{ $product->product_name }}">
                                                                <img class="product_hover_img" src="{{ asset($popularColor->thumbnail) }}" alt="{{ $product->product_name }} Hover Image">
                                                            @else
                                                                <img src="{{ asset('frontend/assets/images/no-image.png') }}" alt="{{ $product->product_name }}">
                                                                <img class="product_hover_img" src="{{ asset('frontend/assets/images/no-image.png') }}" alt="{{ $product->product_name }} Hover Image">
                                                            @endif
                                                        </a>
                                                        <div class="product_action_box">
                                                            <ul class="list_none pr_action_btn">
                                                                <!-- Add to Cart Action -->
                                                                <li>
                                                                    <a href="javascript:void(0)" class="add-to-cart" data-id="{{ $product->id }}" data-price="{{ $product->discount_price ?? $product->selling_price }}" data-qty="1" title="{{ __('site.product.add_to_cart') }}">
                                                                        <i class="icon-basket-loaded"></i>
                                                                    </a>
                                                                </li>
                                                                <!-- Compare Action -->
                                                                <li>
                                                                    <a href="javascript:void(0)" onclick="addToCompare({{ $product->id }})" title="{{ __('site.product.compare') }}">
                                                                        <i class="icon-shuffle"></i>
                                                                    </a>
                                                                </li>
                                                                <!-- Buy Now Action -->
                                                                
                                                                <li>
                                                                    <a href="{{ route('checkout', ['product_id' => $product->id]) }}" class="buy-now-btn" title="{{ __('site.product.buy_now') }}">
                                                                        <i class="icon-bag"></i>
                                                                    </a>
                                                                </li>
                                                                <!-- Quick View Action -->
                                                                <li>
                                                                    <a href="javascript:void(0)" id="{{$product->id}}" class="Quickview" data-bs-toggle="modal" data-bs-target="#quickviewModal" title="{{ __('site.product.quick_view') }}">
                                                                        <i class="icon-magnifier-add"></i>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="product_info">
                                                        <h6 class="product_title"><a href="{{ route('product.details', $product->product_slug) }}">{{ $product->product_name }}</a></h6>
                                                        <div class="product_price">
                                                            @if ($product->discount_price == null)
                                                                <span class="price">{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</span>
                                                            @else
                                                                <span class="price">{{ $setting->currency }}{{ number_format((float) $product->discount_price, 2) }}</span>
                                                                <del>{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</del>
                                                                @php
                                                                    $discount = round(($sellingPrice - $discountPrice) / $sellingPrice * 100);
                                                                @endphp
                                                                <br>
                                                                <div class="on_sale">
                                                                    <span>{{ $discount }}% Off</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                   
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- END SECTION SHOP -->

    <!-- START SECTION BANNER --> 
    <div class="section pb_20 small_pt">
        <div class="custom-container">
            <div class="row">
                @php
                    // Category theke 3-ti ads newa hocche
                    $homeBanners = $categories->flatMap->ads->take(3);
                    
                    // Default image list
                    $defaultImages = [
                        'frontend/assets/images/shop_banner_img7.jpg',
                        'frontend/assets/images/shop_banner_img8.jpg',
                        'frontend/assets/images/shop_banner_img9.jpg',
                    ];
                @endphp

                @for($i = 0; $i < 3; $i++)
                    @php
                        $banner = $homeBanners[$i] ?? null;
                        $imageUrl = $banner ? asset($banner->image) : asset($defaultImages[$i]);
                        
                        // Shudhu Category Name display hobe
                        $categoryName = $banner->category->category_name ?? $banner->category->name ?? ($categories[$i]->category_name ?? 'Category');
                        
                        // Route Link
                        $targetLink = route('slug.handler', $banner->category->category_slug ?? $banner->category->slug ?? ($categories[$i]->category_slug ?? $categories[$i]->slug ?? ''));
                    @endphp

                    <div class="col-md-4">
                        <div class="sale-banner mb-3 mb-md-4 position-relative">
                            <a class="hover_effect1" href="{{ $targetLink }}">
                                <img src="{{ $imageUrl }}" alt="{{ $categoryName }}">
                            </a>

                            {{-- Dan Pashe Upor-Nich Align Ebong Boro Font --}}
                            <div class="banne_info" style="position: absolute; top: 50%; right: 20px; transform: translateY(-50%); z-index: 2; max-width: 55%; text-align: right; display: flex; flex-direction: column; align-items: flex-end;">
                                @if($banner && $banner->discount_text)
                                    <h6 style="font-size: 16px; margin-bottom: 4px; color: #333; font-weight: 600; display: block;">{{ $banner->discount_text }}</h6>
                                @else
                                    <h6 style="font-size: 16px; margin-bottom: 4px; color: #333; font-weight: 600; display: block;">20% Off</h6>
                                @endif

                                {{-- Category Name --}}
                                <h4 style="font-size: 22px; font-weight: 700; line-height: 1.2; margin-bottom: 8px; color: #111; display: block; word-wrap: break-word; white-space: normal;">
                                    {{ $categoryName }}
                                </h4>

                                {{-- Dynamic Shop Now Route --}}
                                <a href="{{ $targetLink }}" style="font-size: 14px; font-weight: bold; text-decoration: underline; display: inline-block;">
                                    Shop Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endfor

            </div>
        </div>
    </div>
    <!-- END SECTION BANNER --> 

    <!-- START SECTION SHOP -->
    @if($today_deal)

        <div class="section pt-0 pb-0">

            <div class="custom-container">

                <div class="row">

                    <div class="col-md-12">

                        <div class="heading_tab_header">

                            <div class="heading_s2">

                                <h4>
                                    Deal Of The Day
                                </h4>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-12">

                        <div
                            class="product_slider carousel_slider owl-carousel owl-theme nav_style3"
                            data-loop="true"
                            data-dots="false"
                            data-nav="true"
                            data-margin="30"
                            data-responsive='{"0":{"items": "1"}, "650":{"items": "2"}, "1199":{"items": "2"}}'
                        >

                            @php

                                /*
                                |--------------------------------------------------------------------------
                                | Product
                                |--------------------------------------------------------------------------
                                */

                                $product = $today_deal;


                                /*
                                |--------------------------------------------------------------------------
                                | Product Color Image
                                |--------------------------------------------------------------------------
                                */

                                $productColor = $product->colors
                                    ->whereNotNull('thumbnail')
                                    ->first();


                                /*
                                |--------------------------------------------------------------------------
                                | Price
                                |--------------------------------------------------------------------------
                                */

                                $price = $product->discount_price
                                    ?? $product->selling_price;


                                /*
                                |--------------------------------------------------------------------------
                                | Discount
                                |--------------------------------------------------------------------------
                                */

                                $discount = null;

                                if (
                                    $product->discount_price &&
                                    $product->selling_price > 0
                                ) {

                                    $discount = round(

                                        (
                                            ($product->selling_price - $product->discount_price)
                                            / $product->selling_price
                                        ) * 100

                                    );

                                }


                                /*
                                |--------------------------------------------------------------------------
                                | Stock / Sold
                                |--------------------------------------------------------------------------
                                */

                                $soldQuantity =
                                    $product->sold_quantity ?? 0;

                                $stockQuantity =
                                    $product->stock_quantity ?? 0;

                                $total =
                                    $soldQuantity + $stockQuantity;

                                $percentage = 0;

                                if ($total > 0) {

                                    $percentage =
                                        ($soldQuantity / $total) * 100;

                                }


                                /*
                                |--------------------------------------------------------------------------
                                | Countdown
                                |--------------------------------------------------------------------------
                                */

                                $countdownTime =
                                    $product->countdown_time
                                    ?? now()
                                        ->addDays(2)
                                        ->format('Y/m/d H:i:s');

                            @endphp


                            <div class="item">

                                <div class="deal_wrap">


                                    {{-- PRODUCT IMAGE --}}

                                    <div class="product_img">

                                        <a href="{{ route('product.details', $product->product_slug) }}">

                                            @if($productColor && $productColor->thumbnail)

                                                <img
                                                    src="{{ asset($productColor->thumbnail) }}"
                                                    alt="{{ $product->product_name }}"
                                                >

                                            @else

                                                <img
                                                    src="{{ asset('frontend/assets/images/no-image.png') }}"
                                                    alt="{{ $product->product_name }}"
                                                >

                                            @endif

                                        </a>

                                    </div>


                                    {{-- DEAL CONTENT --}}

                                    <div class="deal_content">

                                        <div class="product_info">


                                            {{-- SUBCATEGORY --}}

                                            <h6>

                                                {{ $product->subcategory->subcategory_name ?? '' }}

                                            </h6>


                                            {{-- PRODUCT NAME --}}

                                            <h5>

                                                <a href="{{ route('product.details', $product->product_slug) }}">

                                                    {{ Str::limit($product->product_name, 20) }}

                                                </a>

                                            </h5>


                                            {{-- PRICE --}}

                                            <div class="product_price">

                                                @if($product->discount_price == null)

                                                    <span class="price">

                                                        {{ $setting->currency }}

                                                        {{ number_format((float) $product->selling_price, 2) }}

                                                    </span>

                                                @else

                                                    <span class="price">

                                                        {{ $setting->currency }}

                                                        {{ number_format((float) $product->discount_price, 2) }}

                                                    </span>

                                                    @if($discount)

                                                        <del>

                                                            {{ $setting->currency }}

                                                            {{ number_format((float) $product->selling_price, 2) }}

                                                        </del>

                                                    @endif

                                                @endif

                                            </div>


                                        </div>


                                        {{-- STOCK PROGRESS --}}

                                        <div class="deal_progress">

                                            <span class="stock-sold">

                                                Already Sold:

                                                <strong>
                                                    {{ $soldQuantity }}
                                                </strong>

                                            </span>


                                            <span class="stock-available">

                                                Available:

                                                <strong>
                                                    {{ $stockQuantity }}
                                                </strong>

                                            </span>


                                            <div class="progress">

                                                <div
                                                    class="progress-bar"
                                                    role="progressbar"
                                                    aria-valuenow="{{ $percentage }}"
                                                    aria-valuemin="0"
                                                    aria-valuemax="100"
                                                    style="width:{{ $percentage }}%"
                                                >

                                                    {{ round($percentage) }}%

                                                </div>

                                            </div>

                                        </div>


                                        {{-- COUNTDOWN --}}

                                        <div
                                            class="countdown_time countdown_style4 mb-4"
                                            data-time="{{ $countdownTime }}"
                                        ></div>


                                    </div>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endif
    <!-- END SECTION SHOP -->

    <!-- START SECTION SHOP -->
    <div class="section small_pt small_pb">
        <div class="custom-container">
            <div class="row">
                {{-- <div class="col-xl-3 d-none d-xl-block">
                    <div class="sale-banner">
                        <a class="hover_effect1" href="#">
                            <img src="{{ asset($trendy_product_new->thumbnail) }}" alt="shop_banner_img10">
                        </a>
                    </div>
                </div> --}}
                
                @if(isset($trendy_product_new) && $trendy_product_new)
                    @php
                        // Dynamic Image Logic
                        $bannerImage = $trendy_product_new->colors?->first()?->thumbnail 
                                    ?? $trendy_product_new->thumbnail 
                                    ?? $trendy_product_new->product_thambnail 
                                    ?? null;

                        if ($bannerImage && str_starts_with($bannerImage, 'public/')) {
                            $bannerImage = substr($bannerImage, 7);
                        }
                    @endphp

                    <div class="col-xl-3 d-none d-xl-block">
                        <div class="banner">
                            {{-- Discount Calculation --}}
                            @if (!empty($trendy_product_new->discount_price) && $trendy_product_new->selling_price > 0)
                                @php
                                    $sellingPrice = (float) $trendy_product_new->selling_price;
                                    $discountPrice = (float) $trendy_product_new->discount_price;
                                    $discount = round((($sellingPrice - $discountPrice) / $sellingPrice) * 100);
                                @endphp
                                <div class="discount">
                                    Up to {{ $discount }}% Off
                                </div>
                            @endif

                            <h1>{{ __('site.home.new_collection') }}</h1>
                            
                            {{-- Shop Now Link --}}
                            <a href="{{ route('product.details', $trendy_product_new->product_slug ?? '#') }}" class="shop-now">
                                Shop Now →
                            </a>

                            {{-- Product Banner Image (Shorter Size & Blended Background) --}}
                            @if(!empty($bannerImage))
                                <img src="{{ asset($bannerImage) }}" 
                                    alt="{{ $trendy_product_new->product_name ?? 'Product Image' }}" 
                                    class="product-image"
                                    style="max-width: 75%; height: auto; display: block; margin: 15px auto; mix-blend-mode: multiply; object-fit: contain;">
                            @else
                                <img src="{{ asset('frontend/assets/images/no-image.png') }}" 
                                    alt="No Image" 
                                    class="product-image"
                                    style="max-width: 75%; height: auto; display: block; margin: 15px auto; mix-blend-mode: multiply; object-fit: contain;">
                            @endif

                            {{-- Category Name --}}
                            <div class="vertical-text">
                                {{ $trendy_product_new->category?->category_name ?? 'New Collection' }}
                            </div>
                        </div>
                    </div>
                @endif
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-12">
                            <div class="heading_tab_header">
                                <div class="heading_s2">
                                    <h4>{{ __('site.home.trending_products') }}</h4>
                                </div>
                                <div class="view_all">
                                    <a href="{{ route('trending.products') }}" class="text_default">
                                        <i class="linearicons-power"></i> <span>{{ __('site.home.view_all') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            @if(isset($trendy_product) && count($trendy_product) > 0)
                                <div class="product_slider carousel_slider owl-carousel owl-theme dot_style1" data-loop="false" data-margin="20" data-responsive='{"0":{"items": "1"}, "481":{"items": "2"}, "768":{"items": "3"}, "991":{"items": "4"}}'>
                                    @foreach ($trendy_product as $product)
                                        @php
                                            $primaryImage = null;
                                            if (isset($product->colors) && count($product->colors) > 0 && !empty($product->colors->first()->thumbnail)) {
                                                $primaryImage = $product->colors->first()->thumbnail;
                                            } else {
                                                $primaryImage = $product->thumbnail;
                                            }

                                            $sellingPrice = (float) $product->selling_price;
                                            $discountPrice = $product->discount_price ? (float) $product->discount_price : null;
                                        @endphp
                                        <div class="item">
                                            <div class="product_wrap">
                                                <div class="product_img">
                                                    <a href="{{ route('product.details', $product->product_slug) }}">
                                                        @if(!empty($primaryImage))
                                                            <img src="{{ asset($primaryImage) }}" alt="{{ $product->product_name }}">
                                                        @else
                                                            <img src="{{ asset('frontend/assets/images/no-image.png') }}" alt="No Image">
                                                        @endif
                                                    </a>
                                                    <div class="product_action_box">
                                                        <ul class="list_none pr_action_btn">
                                                            {{-- Buy Now Direct Link (No JS Loading Class) --}}
                                                            <!-- Add to Cart Action -->
                                                            <li>
                                                                <a href="javascript:void(0)" class="add-to-cart" data-id="{{ $product->id }}" data-price="{{ $product->discount_price ?? $product->selling_price }}" data-qty="1" title="{{ __('site.product.add_to_cart') }}">
                                                                    <i class="icon-basket-loaded"></i>
                                                                </a>
                                                            </li>
                                                            <!-- Compare Action -->
                                                            <li>
                                                                <a href="javascript:void(0)" onclick="addToCompare({{ $product->id }})" title="{{ __('site.product.compare') }}">
                                                                    <i class="icon-shuffle"></i>
                                                                </a>
                                                            </li>
                                                            <li class="buy-now-item">
                                                                <a href="{{ route('checkout', ['product_id' => $product->id, 'qty' => 1]) }}" class="btn-buy-now" title="{{ __('site.product.buy_now') }}">
                                                                    <i class="icon-bag"></i>
                                                                </a>
                                                            </li>
                                                            
                                                            {{-- Quick View Button --}}
                                                            <li>
                                                                <a href="#" id="{{ $product->id }}" class="Quickview" data-bs-toggle="modal" data-bs-target="#quickviewModal" title="{{ __('site.product.quick_view') }}">
                                                                    <i class="icon-magnifier-add"></i>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="product_info">
                                                    <h6 class="product_title"><a href="{{ route('product.details', $product->product_slug) }}">{{ $product->product_name }}</a></h6>
                                                    <div class="product_price">
                                                        @if ($discountPrice == null)
                                                            <span class="price">{{ $setting->currency ?? '$' }}{{ number_format($sellingPrice, 2) }}</span>
                                                        @else
                                                            <span class="price">{{ $setting->currency ?? '$' }}{{ number_format($discountPrice, 2) }}</span>
                                                            <del>{{ $setting->currency ?? '$' }}{{ number_format($sellingPrice, 2) }}</del>
                                                        @endif
                                                    </div>
                                                  
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center p-3">{{ __('site.home.no_trending') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END SECTION SHOP -->

    <!-- Home Category Wise product -->
    @foreach($home_category as $home)
        @php
            $cat_product = App\Models\product::where('category_id', $home->id)
                ->orderBy('id', 'ASC')
                ->limit(24)
                ->get();

            // foreach ($cat_product as $product) {
            //     $product->reviewCount = App\Models\review::where('product_id', $product->id)->count();
            //     $product->averageRating = App\Models\review::where('product_id', $product->id)->avg('rating');
            // }
        @endphp

        <div class="section small_pt small_pb">
            <div class="custom-container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="row">
                            <div class="col-12">
                                <div class="heading_tab_header">
                                    <div class="heading_s2">
                                        <h4>{{ $home->category_name }}</h4>
                                    </div>
                                    <div class="view_all">
                                        <a href="{{ route('slug.handler', $home->category_slug) }}" class="text_default">
                                            <i class="linearicons-power"></i> <span>{{ __('site.home.view_all') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="product_slider carousel_slider owl-carousel owl-theme dot_style1" data-loop="true" data-margin="20" data-responsive='{"0":{"items": "1"},"210":{"items": "2"} ,"481":{"items": "3"}, "768":{"items": "4"}, "991":{"items": "5"}}'>
                                    @foreach ($cat_product as $product)
                                        @php
                                            $imgSrc = $product->thumbnail 
                                                    ?? $product->product_thambnail 
                                                    ?? $product->colors?->first()?->thumbnail 
                                                    ?? $product->image 
                                                    ?? null;

                                            if ($imgSrc) {
                                                if (str_starts_with($imgSrc, 'public/')) {
                                                    $imgSrc = substr($imgSrc, 7);
                                                }
                                                $finalImage = asset($imgSrc);
                                            } else {
                                                $finalImage = asset('frontend/assets/images/no-image.png');
                                            }
                                        @endphp

                                        <div class="item">
                                            <div class="product_wrap">
                                                <div class="product_img">
                                                    <a href="{{ route('product.details', $product->product_slug) }}">
                                                        <img src="{{ $finalImage }}" alt="{{ $product->product_name }}">
                                                        <img class="product_hover_img" src="{{ $finalImage }}" alt="{{ $product->product_name }} Hover Image">
                                                    </a>
                                                    <div class="product_action_box">
                                                        <ul class="list_none pr_action_btn">
                                                            {{-- Buy Now Button (Direct Link, No JS Loading Class) --}}
                                                            <!-- Add to Cart Action -->
                                                            <li>
                                                                <a href="javascript:void(0)" class="add-to-cart" data-id="{{ $product->id }}" data-price="{{ $product->discount_price ?? $product->selling_price }}" data-qty="1" title="{{ __('site.product.add_to_cart') }}">
                                                                    <i class="icon-basket-loaded"></i>
                                                                </a>
                                                            </li>
                                                            <!-- Compare Action -->
                                                            <li>
                                                                <a href="javascript:void(0)" onclick="addToCompare({{ $product->id }})" title="{{ __('site.product.compare') }}">
                                                                    <i class="icon-shuffle"></i>
                                                                </a>
                                                            </li>
                                                            <li class="buy-now-item">
                                                                <a href="{{ route('checkout', ['product_id' => $product->id, 'qty' => 1]) }}" class="btn-buy-now" title="{{ __('site.product.buy_now') }}">
                                                                    <i class="icon-bag"></i>
                                                                </a>
                                                            </li>
                                                            
                                                            {{-- Quick View Button --}}
                                                            <li>
                                                                <a href="#" id="{{ $product->id }}" class="Quickview" data-bs-toggle="modal" data-bs-target="#quickviewModal" title="{{ __('site.product.quick_view') }}">
                                                                    <i class="icon-magnifier-add"></i>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="product_info">
                                                    <h6 class="product_title"><a href="{{ route('product.details', $product->product_slug) }}">{{ $product->product_name }}</a></h6>
                                                    <div class="product_price">
                                                        @if ($product->discount_price == null)
                                                            <span class="price">{{ $setting->currency ?? '$' }}{{ number_format((float) $product->selling_price, 2) }}</span>
                                                        @else
                                                            <span class="price">{{ $setting->currency ?? '$' }}{{ number_format((float) $product->discount_price, 2) }}</span>
                                                            <del>{{ $setting->currency ?? '$' }}{{ number_format((float) $product->selling_price, 2) }}</del>
                                                            @php
                                                                $sellingPrice = (float) $product->selling_price;
                                                                $discountPrice = (float) $product->discount_price;
                                                                $discount = round(($sellingPrice - $discountPrice) / $sellingPrice * 100);
                                                            @endphp
                                                            <br>
                                                            <div class="on_sale">
                                                                <span>{{ $discount }}% Off</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- END SECTION SHOP -->

    <!-- START SECTION CLIENT LOGO -->
    <div class="section pt-0 small_pb">
        <div class="custom-container">
            <div class="row">
                <div class="col-md-12">
                    <div class="heading_tab_header">
                        <div class="heading_s2">
                            <h4>{{ __('site.home.our_brands') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="client_logo carousel_slider owl-carousel owl-theme nav_style3" data-dots="false" data-nav="true" data-margin="30" data-loop="true" data-autoplay="true" data-responsive='{"0":{"items": "2"}, "480":{"items": "3"}, "767":{"items": "4"}, "991":{"items": "5"}, "1199":{"items": "6"}}'>
                        @foreach ($brands as $brand)
                            <div class="item">
                                <div class="cl_logo">
                                    <a href="{{ route('brand.products', $brand->brand_slug ?: $brand->id) }}" title="{{$brand->brand_name}}">
                                        <img src="{{asset($brand->brand_logo)}}" alt="{{$brand->brand_name}}" style="width: 163px; height: 85px; object-fit: contain; display: block; margin: 0 auto;"/>
                                    </a>
                                    
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END SECTION CLIENT LOGO -->

    <!-- START SECTION SHOP -->
    <div class="section pt-0 pb_20">
        <div class="custom-container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="heading_tab_header">
                                <div class="heading_s2">
                                    <h4>{{ __('site.home.featured_products') }}</h4>
                                </div>
                                <div class="view_all">
                                    <a href="{{ route('featured.products') }}" class="text_default">
                                        <span>{{ __('site.home.view_all') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="product_slider carousel_slider product_list owl-carousel owl-theme nav_style5" data-nav="true" data-dots="false" data-loop="true" data-margin="20" data-responsive='{"0":{"items": "1"}, "380":{"items": "1"}, "640":{"items": "2"}, "991":{"items": "1"}}'>
                                @foreach ($featured->chunk(3) as $productChunk)
                                    <div class="item">
                                        @foreach ($productChunk as $product)
                                            <div class="product_wrap">
                                                <div class="product_img">
                                                    <a href="{{ route('product.details', $product->product_slug) }}">
                                                        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->product_name }}">
                                                        <img class="product_hover_img" src="{{ asset($product->thumbnail) }}" alt="{{ $product->product_name }} Hover Image">
                                                    </a>
                                                </div>
                                                <div class="product_info">
                                                    <h6 class="product_title"><a href="{{ route('product.details', $product->product_slug) }}">{{ $product->product_name }}</a></h6>
                                                    <div class="product_price">
                                                        @if ($product->discount_price == null)
                                                            <span class="price">{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</span>
                                                        @else
                                                            <span class="price">{{ $setting->currency }}{{ number_format((float) $product->discount_price, 2) }}</span>
                                                            <del>{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</del>
                                                            @php
                                                                $sellingPrice = (float) $product->selling_price;
                                                                $discountPrice = (float) $product->discount_price;
                                                                $discount = round(($sellingPrice - $discountPrice) / $sellingPrice * 100);
                                                            @endphp
                                                            <br>
                                                            <div class="on_sale">
                                                                <span>{{ $discount }}% Off</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    {{-- <div class="pr_desc">
                                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus blandit massa enim. Nullam id varius nunc id varius nunc.</p>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="heading_tab_header">
                                <div class="heading_s2">
                                    <h4>{{ __('site.home.top_rated_products') }}</h4>
                                </div>
                                <div class="view_all">
                                    <a href="{{ route('top.rated.products') }}" class="text_default">
                                        <span>{{ __('site.home.view_all') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="product_slider carousel_slider product_list owl-carousel owl-theme nav_style5" data-nav="true" data-dots="false" data-loop="true" data-margin="20" data-responsive='{"0":{"items": "1"}, "380":{"items": "1"}, "640":{"items": "2"}, "991":{"items": "1"}}'>
                                @foreach ($top_rated_products->chunk(3) as $productChunk)
                                    <div class="item">
                                        @foreach ($productChunk as $product)
                                            <div class="product_wrap">
                                                <div class="product_img">
                                                    <a href="{{ route('product.details', $product->product_slug) }}">
                                                        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->product_name }}">
                                                        <img class="product_hover_img" src="{{ asset($product->thumbnail) }}" alt="{{ $product->product_name }} Hover Image">
                                                    </a>
                                                </div>
                                                <div class="product_info">
                                                    <h6 class="product_title"><a href="{{ route('product.details', $product->product_slug) }}">{{ $product->product_name }}</a></h6>
                                                    <div class="product_price">
                                                        @if ($product->discount_price == null)
                                                            <span class="price">{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</span>
                                                        @else
                                                            <span class="price">{{ $setting->currency }}{{ number_format((float) $product->discount_price, 2) }}</span>
                                                            <del>{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</del>
                                                            @php
                                                                $sellingPrice = (float) $product->selling_price;
                                                                $discountPrice = (float) $product->discount_price;
                                                                $discount = round(($sellingPrice - $discountPrice) / $sellingPrice * 100);
                                                            @endphp
                                                            <br>
                                                            <div class="on_sale">
                                                                <span>{{ $discount }}% Off</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    {{-- <div class="pr_desc">
                                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus blandit massa enim. Nullam id varius nunc id varius nunc.</p>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="heading_tab_header">
                                <div class="heading_s2">
                                    <h4>{{ __('site.home.popular_products') }}</h4>
                                </div>
                                <div class="view_all">
                                    <a href="{{ route('popular.products') }}" class="text_default">
                                        <span>{{ __('site.home.view_all') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="product_slider carousel_slider product_list owl-carousel owl-theme nav_style5" data-nav="true" data-dots="false" data-loop="true" data-margin="20" data-responsive='{"0":{"items": "1"}, "380":{"items": "1"}, "640":{"items": "2"}, "991":{"items": "1"}}'>
                                @foreach ($popular_product->chunk(3) as $productChunk)
                                    <div class="item">
                                        @foreach ($productChunk as $product)
                                            <div class="product_wrap">
                                                <div class="product_img">
                                                    <a href="{{ route('product.details', $product->product_slug) }}">
                                                        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->product_name }}">
                                                        <img class="product_hover_img" src="{{ asset($product->thumbnail) }}" alt="{{ $product->product_name }} Hover Image">
                                                    </a>
                                                </div>
                                                <div class="product_info">
                                                    <h6 class="product_title"><a href="{{ route('product.details', $product->product_slug) }}">{{ $product->product_name }}</a></h6>
                                                    <div class="product_price">
                                                        @if ($product->discount_price == null)
                                                            <span class="price">{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</span>
                                                        @else
                                                            <span class="price">{{ $setting->currency }}{{ number_format((float) $product->discount_price, 2) }}</span>
                                                            <del>{{ $setting->currency }}{{ number_format((float) $product->selling_price, 2) }}</del>
                                                            @php
                                                                $sellingPrice = (float) $product->selling_price;
                                                                $discountPrice = (float) $product->discount_price;
                                                                $discount = round(($sellingPrice - $discountPrice) / $sellingPrice * 100);
                                                            @endphp
                                                            <br>
                                                            <div class="on_sale">
                                                                <span>{{ $discount }}% Off</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    {{-- <div class="pr_desc">
                                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus blandit massa enim. Nullam id varius nunc id varius nunc.</p>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END SECTION SHOP -->

    <!-- START SECTION SUBSCRIBE NEWSLETTER -->
    <div class="section bg_default small_pt small_pb">
        <div class="custom-container">	
            <div class="row align-items-center">	
                <div class="col-md-6">
                    <div class="newsletter_text text_white">
                        <h3>{{ __('site.home.join_newsletter') }}</h3>
                        <p> Register now to get updates on promotions. </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="newsletter_form2 rounded_input">
                        <form>
                            <input type="text" required="" class="form-control" placeholder="Enter Email Address">
                            <button type="submit" class="btn btn-dark btn-radius" name="submit" value="Submit">{{ __('site.home.subscribe') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- START SECTION SUBSCRIBE NEWSLETTER -->

</div>

<!-- Product Quick View Modal -->
<div class="modal fade"  id="quickviewModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="quick_view_body">
        
    </div>
</div>

<!-- Include jQuery library -->
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- Include Bootstrap JS -->
{{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
<script type="text/javascript">
   $(document).on('click', '.Quickview', function() {
        var id = $(this).attr('id');
        // alert(id); check id is pass or not
        $.ajax({
                url: "{{url("/product-quick-view/")}}/" + id,
                type: 'GET',
                success: function(data) {
                    $("#quick_view_body").html(data);
                }
            });
        });
</script>


<!-- END MAIN CONTENT -->
<!-- START FOOTER -->
@include('frontend.layouts.footer')
<!-- END FOOTER -->


@endsection