@extends('layouts.app')
@section('meta_title'){{ $product->product_name }} - {{ $seo->meta_title ?? config('app.name') }}@endsection
@section('meta_description'){{ mb_substr(strip_tags($product->description ?? ''), 0, 160) }}@endsection
@section('og_title'){{ $product->product_name }}@endsection
@section('og_description'){{ mb_substr(strip_tags($product->description ?? ''), 0, 160) }}@endsection
@section('og_type', 'product')
@section('og_image'){{ asset($product->thumbnail ?? 'frontend/assets/images/no-image.png') }}@endsection
@section('title','Product')
@section('content')

<!-- START HEADER -->
@include('frontend.layouts.nheader')
<!-- END HEADER -->

<!-- START SECTION BREADCRUMB -->
<div class="breadcrumb_section bg_gray page-title-mini">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <div class="page-title">
          <h1>{{ __('site.product.product_detail') }}</h1>
        </div>
      </div>
      <div class="col-md-6">
        <ol class="breadcrumb justify-content-md-end">
          <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('site.common.home') }}</a></li>
          <li class="breadcrumb-item"><a href="#">{{ $product->category->category_name }}</a></li>
          <li class="breadcrumb-item"><a href="#">{{ $product->subcategory->subcategory_name }}</a></li>
        </ol>
      </div>
    </div>
  </div>
</div>
<!-- END SECTION BREADCRUMB -->

<!-- START MAIN CONTENT -->
<div class="main_content">
  <div class="section">
    <div class="container"> 
      @php 
          $selectedColor = $product->colors->first(); 
          $selectedThumbnail = null; 
          $selectedImages = []; 

          if ($selectedColor) { 
              $selectedThumbnail = $selectedColor->thumbnail; 
              $selectedImages = is_array($selectedColor->images) ? $selectedColor->images : json_decode($selectedColor->images, true); 
              if (!is_array($selectedImages)) { 
                  $selectedImages = []; 
              } 
          } else {
              $selectedThumbnail = $product->thumbnail;
              $selectedImages = is_array($product->images) ? $product->images : json_decode($product->images, true) ?? [];
          }
      @endphp 

      <div class="row">
        <!-- PRODUCT IMAGE SECTION -->
        <div class="col-lg-6 col-md-6 mb-4 mb-md-0">
          <div class="product-image">
            <div class="product_img_box"> 
              @if($selectedThumbnail) 
                <img id="product_img" src="{{ asset($selectedThumbnail) }}" data-zoom-image="{{ asset($selectedThumbnail) }}" alt="{{ $product->product_name }}" /> 
              @else 
                <img id="product_img" src="{{ asset('frontend/assets/images/no-image.png') }}" data-zoom-image="{{ asset('frontend/assets/images/no-image.png') }}" alt="{{ $product->product_name }}" /> 
              @endif 
              <a href="#" class="product_img_zoom" title="Zoom">
                <span class="linearicons-zoom-in"></span>
              </a>
            </div>

            <!-- PRODUCT GALLERY -->
            <div id="pr_item_gallery" class="product_gallery_item slick_slider" data-slides-to-show="4" data-slides-to-scroll="1" data-infinite="false"> 
              @if(!empty($selectedImages)) 
                @foreach ($selectedImages as $key => $image) 
                  <div class="item">
                    <a href="#" class="product_gallery_item {{ $key == 0 ? 'active' : '' }}" data-image="{{ asset($image) }}" data-zoom-image="{{ asset($image) }}">
                      <img src="{{ asset($image) }}" alt="product_small_img{{ $key + 1 }}" />
                    </a>
                  </div> 
                @endforeach 
              @elseif($selectedThumbnail) 
                <div class="item">
                  <a href="#" class="product_gallery_item active" data-image="{{ asset($selectedThumbnail) }}" data-zoom-image="{{ asset($selectedThumbnail) }}">
                    <img src="{{ asset($selectedThumbnail) }}" alt="{{ $product->product_name }}" />
                  </a>
                </div> 
              @else 
                <p>{{ __('site.product.no_images') }}</p> 
              @endif 
            </div>
          </div>
          <br>

          <!-- YouTube Video Embed --> 
          @if(!empty($product->video)) 
            <strong>Product Video:</strong>
            <div class="embed-responsive embed-responsive-16by9">
              <iframe width="500" height="280" src="https://www.youtube.com/embed/{{ $product->video }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div> 
          @endif
        </div>

        <!-- PRODUCT DETAILS SECTION -->
        <div class="col-lg-6 col-md-6">
          <div class="pr_detail">
            <div class="product_description">
              <h4 class="product_title">
                <a href="#">{{ $product->product_name }}</a>
              </h4>
              <h6 class="product_title">
                @if($product->brand)<a href="{{ route('brand.products', $product->brand->brand_slug ?: $product->brand->id) }}">Brand: {{ $product->brand->brand_name }}</a>@endif
              </h6>
              <h6 class="product_title">
                <a href="#">Stock: {{ $product->stock_quantity }}</a>
              </h6>

              <!-- PRICE -->
              <div class="product_price"> 
                @if (!$product->has_valid_discount)
                  <span class="price">{{ $setting->currency }}{{ $product->selling_price }}</span>
                  <del></del> 
                @else 
                  <span class="price">{{ $setting->currency }}{{ $product->discount_price }}</span>
                  <del>{{ $setting->currency }}{{ $product->selling_price }}</del> 
                  @php $discount = ($product->selling_price - $product->discount_price) / $product->selling_price * 100; @endphp 
                  <div class="on_sale">
                    <span>{{ round($discount) }}% Off</span>
                  </div> 
                @endif
              </div>
              <br>

              <!-- SHORT DESCRIPTION -->
              @php $shortDesc = trim((string) $product->short_description); @endphp
              @if ($shortDesc !== '' && strcasecmp($shortDesc, trim((string) $product->product_name)) !== 0)
              <div class="pr_desc" style="text-align: justify; display: block; clear: both;">
                <p>{{ $shortDesc }}</p>
              </div>
              @endif

              <!-- PRODUCT INFO -->
              <div class="product_sort_info">
                <ul>
                  <li><i class="linearicons-map-marker"></i><strong>Pickup Point:</strong> {{ optional($product->pickuppoint)->pickup_point_name ?? 'N/A' }}</li>
                  <li><i class="linearicons-shield-check"></i> 1 Year Warranty</li>
                  <li><i class="linearicons-sync"></i> 30 Day Return Policy</li>
                  <li><i class="linearicons-bag-dollar"></i> Cash on Delivery available</li>
                </ul>
              </div>

              <!-- PRODUCT COLORS -->
              <div class="pr_switch_wrap">
                <span class="switch_lable">{{ __('site.product.color') }}</span>
                <div class="product_color_switch"> 
                  @if($product->colors->count() > 0) 
                    @foreach ($product->colors as $productColor) 
                      <span class="color_option {{ $loop->first ? 'active' : '' }}" 
                            data-color-id="{{ $productColor->id }}" 
                            data-color="{{ $productColor->color }}" 
                            data-thumbnail="{{ $productColor->thumbnail }}" data-image="{{ $productColor->thumbnail ? asset($productColor->thumbnail) : '' }}" 
                            data-images='@json($productColor->images)' 
                            title="{{ $productColor->color }}" 
                            style="background-color: {{ $productColor->color }}; cursor: pointer;">
                      </span> 
                    @endforeach 
                  @else 
                    <p>{{ __('site.product.no_color') }}</p> 
                  @endif 
                </div>
              </div>

            </div>

            <hr />

            <!-- BUY NOW SECTION -->
            <form action="{{ route('checkout') }}" method="GET" id="buy_now_form">
              <div class="cart_extra">
                <div class="cart-product-quantity">
                  <div class="quantity">
                    <input type="button" value="-" class="minus">
                    <input type="text" name="qty" value="1" title="Qty" class="qty" id="product-qty" size="4">
                    <input type="button" value="+" class="plus">
                  </div>
                </div>

                <!-- Hidden Fields for Color & Product ID -->
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="color" value="{{ optional($product->colors->first())->color ?? '' }}" id="product-color">

                <div class="cart_btn em-action-btns">
                  @if($product->stock_quantity < 1)
                    <button class="btn btn-fill-outline-danger" disabled>
                      <i class="icon-bag"></i> {{ __('site.product.stock_out') }}
                    </button>
                  @else
                    <button type="button" class="btn btn-fill-out add-to-cart em-big-btn em-add-cart" data-id="{{ $product->id }}" data-price="{{ $product->final_price }}" data-qty="1" onclick="this.setAttribute('data-qty', document.getElementById('product-qty').value || 1); this.setAttribute('data-color', document.getElementById('product-color') ? document.getElementById('product-color').value : '');">
                      ADD TO CART
                    </button>
                    <button class="btn btn-fill-out buy-now-btn em-big-btn em-order-now" type="submit" id="buy_now_btn">
                      ORDER NOW
                    </button>
                  @endif
                </div>
              </div>
            </form>

            <hr />

            <!-- PRODUCT META -->
            <ul class="product-meta">
              <li>{{ __('site.product.category') }}: <a href="#">{{ optional($product->category)->category_name }}</a></li>
            </ul>

            <!-- SHARE -->
            <div class="product_share">
              <span>Share:</span>
              <ul class="social_icons">
                <li><a href="{{ $setting->facebook ?? '#' }}"><i class="ion-social-facebook"></i></a></li>
                <li><a href="{{ $setting->twitter ?? '#' }}"><i class="ion-social-twitter"></i></a></li>
                <li><a href="{{ $setting->linkedin ?? '#' }}"><i class="ion-social-linkedin"></i></a></li>
                <li><a href="{{ $setting->youtube ?? '#' }}"><i class="ion-social-youtube-outline"></i></a></li>
                <li><a href="{{ $setting->instragram ?? '#' }}"><i class="ion-social-instagram-outline"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- TABS SECTION -->
      <div class="row">
        <div class="col-12">
          <div class="large_divider clearfix"></div>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="tab-style3">
            <ul class="nav nav-tabs" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description" role="tab" aria-controls="Description" aria-selected="true">{{ __('site.product.description') }}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="Additional-info-tab" data-bs-toggle="tab" href="#Additional-info" role="tab" aria-controls="Additional-info" aria-selected="false">{{ __('site.product.additional_info') }}</a>
              </li>
            </ul>
            <div class="tab-content shop_info_tab">
              <style>
                #Description p { text-align: justify; }
                /* সিঙ্গেল পেজ: ছোট আইকন বাটন — পাশাপাশি, ফাঁকা ফাঁকা */
                .em-action-btns{display:flex !important;flex-wrap:wrap;gap:8px;align-items:center}
                .em-action-btns .btn.em-icon-btn{width:40px;height:40px;min-width:0;margin:0 !important;padding:0 !important;display:inline-flex !important;align-items:center;justify-content:center;border-radius:8px}
                .em-action-btns .btn.em-icon-btn i{font-size:17px;margin:0 !important}
                /* Product page বড় লেখা (reference মানের) */
                .pr_detail .product_title{font-size:28px;line-height:1.35;font-weight:700}
                .pr_detail h6.product_title{font-size:17px;font-weight:600}
                .pr_detail .product_price .price{font-size:32px;font-weight:800}
                .pr_detail .product_price del{font-size:20px}
                .pr_detail .pr_desc p,.pr_detail .product_sort_info li,.pr_detail .product-meta li,.pr_detail .product_share{font-size:16px}
                .em-big-btn{font-size:17px;font-weight:700;padding:14px 28px;border-radius:8px;letter-spacing:.5px}
                .em-add-cart{background:#111 !important;border-color:#111 !important;color:#fff !important}
                .em-order-now{background:#e51b23 !important;border-color:#e51b23 !important;color:#fff !important}
                /* মূল দুটো button-এর hover-এ background black, লেখা সাদা */
                .em-action-btns .em-add-cart:hover,.em-action-btns .em-order-now:hover{background:#000 !important;border-color:#000 !important;color:#fff !important}
                /* Mobile sticky ADD TO CART / ORDER NOW bar (bottom nav-এর উপরে) */
                .em-sticky-bar{display:none}
                @media (max-width:767px){
                  .em-sticky-bar{display:flex;position:fixed;left:0;right:0;bottom:58px;z-index:999;box-shadow:0 -2px 10px rgba(0,0,0,.18)}
                  .em-sticky-bar button{flex:1;border:0;padding:16px 0;font-size:17px;font-weight:800;letter-spacing:.5px;color:#fff}
                  .em-sticky-bar .em-sticky-cart{background:#111}
                  .em-sticky-bar .em-sticky-order{background:#e51b23}
                  @if($product->stock_quantity >= 1)
                  /* Mobile-এ sticky bar থাকলে উপরের মূল ADD TO CART / ORDER NOW লুকানো */
                  .em-action-btns{display:none !important}
                  /* WhatsApp sticky bar (58px bottom + প্রায় 52px) ও bottom nav-এর উপরে */
                  .whatsapp-widget{bottom:128px !important}
                  @endif
                  body{padding-bottom:130px}
                }
              </style>
              <div class="tab-pane fade show active" id="Description" role="tabpanel" aria-labelledby="Description-tab">
                <p>{!! $product->description !!}</p>
              </div>
              <div class="tab-pane fade" id="Additional-info" role="tabpanel" aria-labelledby="Additional-info-tab">
                <table class="table table-bordered">
                  <tr>
                    <td>Stock:</td>
                    <td>{{ $product->stock_quantity }}</td>
                  </tr>
                  <tr>
                    <td>Color:</td>
                    <td>
                      @if($product->colors->count() > 0) 
                        @foreach($product->colors as $productColor) 
                          {{ $productColor->color }}@if(!$loop->last), @endif 
                        @endforeach 
                      @else 
                        N/A 
                      @endif
                    </td>
                  </tr> 
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- END SECTION SHOP -->

@if($product->stock_quantity >= 1)
<div class="em-sticky-bar">
  <button type="button" class="em-sticky-cart add-to-cart" data-id="{{ $product->id }}" data-price="{{ $product->final_price }}" data-qty="1" onclick="this.setAttribute('data-qty', document.getElementById('product-qty') ? document.getElementById('product-qty').value || 1 : 1); this.setAttribute('data-color', document.getElementById('product-color') ? document.getElementById('product-color').value : '');">ADD TO CART</button>
  <button type="button" class="em-sticky-order" onclick="document.getElementById('buy_now_form').requestSubmit();">ORDER NOW</button>
</div>
@endif

<!-- START SECTION SUBSCRIBE NEWSLETTER --> 
@include('frontend.layouts.subscribe')
<!-- END SECTION SUBSCRIBE NEWSLETTER -->

<!-- START FOOTER --> 
@include('frontend.layouts.footer')
<!-- END FOOTER -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- =====================================
    COLOR & GALLERY SCRIPT
====================================== -->
<script>
  $(document).ready(function() {
      // Color Selection & Dynamic Image Switch
      $('.color_option').on('click', function(e) {
          e.preventDefault();
          let colorId = $(this).data('color-id');
          let colorName = $(this).data('color');
          let thumbnail = $(this).data('thumbnail');
          let colorImage = $(this).data('image');
          let images = $(this).attr('data-images');

          $('.color_option').removeClass('active');
          $(this).addClass('active');

          $('#product-color-id').val(colorId);
          $('#product-color').val(colorName);

          if (colorImage) {
              $('#product_img').attr('src', colorImage).attr('data-zoom-image', colorImage);
          } else if (thumbnail) {
              $('#product_img').attr('src', '{{ asset("") }}' + thumbnail).attr('data-zoom-image', '{{ asset("") }}' + thumbnail);
          }

          let gallery = $('#pr_item_gallery');
          if (gallery.hasClass('slick-initialized')) {
              gallery.slick('unslick');
          }
          gallery.empty();

          let imageArray = [];
          try {
              imageArray = JSON.parse(images);
          } catch (error) {
              imageArray = [];
          }

          if (!Array.isArray(imageArray) || imageArray.length === 0) {
              if (thumbnail) {
                  gallery.append(`
                      <div class="item">
                          <a href="#" class="product_gallery_item active" data-image="{{ asset('') }}${thumbnail}" data-zoom-image="{{ asset('') }}${thumbnail}">
                              <img src="{{ asset('') }}${thumbnail}" alt="{{ $product->product_name }}" />
                          </a>
                      </div>
                  `);
              }
          } else {
              imageArray.forEach(function(image, index) {
                  gallery.append(`
                      <div class="item">
                          <a href="#" class="product_gallery_item ${index === 0 ? 'active' : ''}" data-image="{{ asset('') }}${image}" data-zoom-image="{{ asset('') }}${image}">
                              <img src="{{ asset('') }}${image}" alt="product_small_img${index + 1}" />
                          </a>
                      </div>
                  `);
              });
          }

          gallery.slick({
              slidesToShow: 4,
              slidesToScroll: 1,
              infinite: false,
              responsive: [
                  { breakpoint: 768, settings: { slidesToShow: 3 } },
                  { breakpoint: 480, settings: { slidesToShow: 2 } }
              ]
          });
      });

      // Gallery Image Click
      $(document).on('click', '.product_gallery_item', function(e) {
          e.preventDefault();
          let image = $(this).data('image');
          let zoomImage = $(this).data('zoom-image');
          $('.product_gallery_item').removeClass('active');
          $(this).addClass('active');
          $('#product_img').attr('src', image).attr('data-zoom-image', zoomImage);
      });

      // Form Submit Validation for Color
      $('#buy_now_form').on('submit', function(e) {
          let color = $('#product-color').val();
          if ($('.color_option').length > 0 && !color) {
              e.preventDefault();
              if (typeof toastr !== 'undefined') {
                  toastr.warning('Please select a color.');
              } else {
                  alert('Please select a color.');
              }
              return false;
          }
      });
  });
</script>

@endsection