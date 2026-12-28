<footer class="footer_dark">
	<div class="footer_top small_pt pb_20">
        <div class="custom-container">
            <div class="row">
               
                <div class="col-lg-4 col-md-12 col-sm-12">
                	<div class="widget">
                        <div class="footer_logo">
                            <a href="/">
                        <img src="{{asset($setting->logo)}}" alt="logo" style="max-height: 70px; width: auto;"/>
                    </a>
                        </div>

            
                        <p class="mb-3">If you are going to use of Lorem Ipsum need to be sure there isn't anything hidden of text</p>
                        <ul class="contact_info">
                            <li>
                                <i class="ti-location-pin"></i>
                                <p>{{ $setting->address }}</p>
                            </li>
                            <li>
                                <i class="ti-email"></i>
                                <a href="#">{{ $setting->main_email }}</a>
                            </li>
                            <li>
                                <i class="ti-mobile"></i>
                                <p>{{ $setting->phone_one }}</p>
                            </li>
                        </ul>
                    </div>
        		</div>
                
                <div class="col-lg-2 col-md-4 col-sm-6">
                	<div class="widget">
                        <h6 class="widget_title">{{ __('site.footer.useful_links') }}</h6>
                        <ul class="widget_links">
                            @foreach($categories as $category)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('slug.handler', $category->category_slug) }}">
                                        {{ $category->category_name }}
                                    </a>
                                </li>
                            @endforeach
                            <li><a href="{{ route('about') }}">{{ __('site.footer.about_us') }}</a></li>
                            <li><a href="{{ route('contact') }}">{{ __('site.footer.contact') }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12">
                    <div class="widget">
                        <h6 class="widget_title">{{ __('site.footer.product_image') }}</h6>
                        <ul class="widget_instafeed instafeed_col4">
                            @if(isset($featured) && $featured->count() > 0)
                                @foreach ($featured as $featur)
                                    @php
                                        $relatedColor = optional($featur->colors)->first(); 
                                    @endphp

                                    <li>
                                        <a href="{{ route('product.details', $featur->product_slug) }}">
                                            @if($relatedColor && $relatedColor->thumbnail)
                                                <!-- mix-blend-mode সরিয়ে দেওয়া হয়েছে যাতে ঝাপসা না দেখায় -->
                                                <img src="{{ asset($relatedColor->thumbnail) }}" alt="insta_img">
                                            @else
                                                <img src="{{ asset('frontend/assets/images/no-image.png') }}" alt="insta_img">
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="middle_footer">
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="shopping_info">
                        <div class="row justify-content-center">
                            @if(isset($faqs) && $faqs->count() > 0)
                                @foreach($faqs as $faq)
                                    <div class="col-md-4">
                                        <div class="icon_box icon_box_style2">
                                            <div class="icon">
                                                <i class="{{ $faq->icon_class ?? 'flaticon-shipped' }}"></i>
                                            </div>
                                            <div class="icon_box_content">
                                                <h5>{{ $faq->question }}</h5>
                                                <p style="text-align: justify;">{{ $faq->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom_footer border-top-tran">
        <div class="custom-container">
            <div class="row">
                <div class="col-lg-4">
                     <p class="mb-lg-0 text-center">&copy; {{ date('Y') }} <a href="{{ route('index') }}">{{ $seo->meta_author }} Limited</a>, All Right Reserved.</p>
                </div>
                <div class="col-lg-4 order-lg-first">
                    <div class="widget mb-lg-0">
                        <ul class="social_icons text-center text-lg-start">
                            <li><a href="{{ $setting->facebook}}" class="sc_facebook"><i class="ion-social-facebook"></i></a></li>
                            <li><a href="{{ $setting->twiteer}}" class="sc_twitter"><i class="ion-social-twitter"></i></a></li>
                            <li><a href="{{ $setting->linkedin}}" class="sc_linkedin"><i class="ion-social-linkedin"></i></a></li>
                            <li><a href="{{ $setting->youtube}}" class="sc_youtube"><i class="ion-social-youtube-outline"></i></a></li>
                            <li><a href="{{ $setting->instragram}}" class="sc_instagram"><i class="ion-social-instagram-outline"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <ul class="footer_payment text-center text-lg-end">
                        <li><a href="#"><img src="{{asset('/')}}frontend/assets/images/visa.png" alt="visa"></a></li>
                        <li><a href="#"><img src="{{asset('/')}}frontend/assets/images/discover.png" alt="discover"></a></li>
                        <li><a href="#"><img src="{{asset('/')}}frontend/assets/images/master_card.png" alt="master_card"></a></li>
                        <li><a href="#"><img src="{{asset('/')}}frontend/assets/images/paypal.png" alt="paypal"></a></li>
                        <li><a href="#"><img src="{{asset('/')}}frontend/assets/images/amarican_express.png" alt="amarican_express"></a></li>
                    </ul>
                    <p class="text-center text-lg-end mb-0" style="font-size:12px;">Designed & Developed By <a href="https://rokibul.metalheartab.com" target="_blank" rel="noopener">Rokibul Alam</a></p>
                </div>
            </div>
        </div>
    </div>
</footer>
{{-- Visitor log + AdSense slot (hidden until an ad fills) --}}
@php
try {
    if (request()->isMethod('get') && !request()->is('admin*')) {
        $logFile = storage_path('app/visitor-log.jsonl');
        if (file_exists($logFile) && filesize($logFile) > 5242880) { @rename($logFile, $logFile . '.old'); }
        $row = json_encode(['ip' => request()->ip(), 'page' => request()->path() === '/' ? '/' : '/' . request()->path(), 'date' => now('Asia/Dhaka')->toIso8601String()]);
        @file_put_contents($logFile, $row . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
} catch (\Throwable $e) {}
$adCode = (string) (\App\Models\Setting::first()->google_adsense ?? '');
$adClient = null; $adSlot = null;
if (preg_match('/ca-pub-[0-9]+/', $adCode, $m)) { $adClient = $m[0]; }
if (preg_match('/data-ad-slot=["\']([0-9]+)["\']/', $adCode, $m)) { $adSlot = $m[1]; }
@endphp
@if($adClient)
<div id="rymos-ad-slot" style="display:none;text-align:center;padding:8px 0;overflow:hidden">
<ins class="adsbygoogle" style="display:block" data-ad-client="{{ $adClient }}" @if($adSlot) data-ad-slot="{{ $adSlot }}" @endif data-ad-format="auto" data-full-width-responsive="true"></ins>
</div>
<script>
(function(){try{(adsbygoogle=window.adsbygoogle||[]).push({});}catch(e){}
var box=document.getElementById('rymos-ad-slot');if(!box)return;var ins=box.querySelector('ins');var n=0;
var t=setInterval(function(){n++;if(ins&&(ins.getAttribute('data-ad-status')==='filled'||ins.querySelector('iframe'))){box.style.display='block';clearInterval(t);}else if(n>=10){clearInterval(t);}},1000);})();
</script>
@endif

{{-- Product structured data (JSON-LD) --}}
@if(isset($product) && $product instanceof \App\Models\Product)
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->product_name,
    'image' => $product->product_thumbnail ? [asset($product->product_thumbnail)] : [],
    'description' => \Illuminate\Support\Str::limit(strip_tags((string) ($product->meta_description ?? $product->short_description ?? '')), 300),
    'sku' => (string) ($product->product_code ?? $product->id),
    'brand' => ['@type' => 'Brand', 'name' => optional($product->brand)->name ?? 'Rymos'],
    'offers' => [
        '@type' => 'Offer',
        'url' => url()->current(),
        'priceCurrency' => 'BDT',
        'price' => (string) ($product->discount_price ?? $product->selling_price),
        'availability' => ($product->stock_quantity > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'itemCondition' => 'https://schema.org/NewCondition',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif
