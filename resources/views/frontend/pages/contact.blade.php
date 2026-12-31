@extends('layouts.app')

@section('content')

@include('frontend.layouts.nheader')

<!-- START SECTION BREADCRUMB -->
<div class="breadcrumb_section bg_gray page-title-mini">
    <div class="container"><!-- STRART CONTAINER -->
        <div class="row align-items-center">
        	<div class="col-md-6">
                <div class="page-title">
            		<h1>Contact</h1>
                </div>
            </div>
            <div class="col-md-6">
                <ol class="breadcrumb justify-content-md-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active">Contact</li>
                </ol>
            </div>
        </div>
    </div><!-- END CONTAINER-->
</div>
<!-- END SECTION BREADCRUMB -->

<!-- START MAIN CONTENT -->
<div class="main_content">

<!-- START SECTION CONTACT -->
<div class="section pb_70">
	<div class="container">
        <div class="row">
            <div class="col-xl-4 col-md-6">
            	<div class="contact_wrap contact_style3">
                    <div class="contact_icon">
                        <i class="linearicons-map2"></i>
                    </div>
                    <div class="contact_text">
                        <span>Address</span>
                        <p>{{ $setting->address }}</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
            	<div class="contact_wrap contact_style3">
                    <div class="contact_icon">
                        <i class="linearicons-envelope-open"></i>
                    </div>
                    <div class="contact_text">
                        <span>Email Address</span>
                        <a href="{{ $setting->main_email }}">{{ $setting->main_email }} </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
            	<div class="contact_wrap contact_style3">
                    <div class="contact_icon">
                        <i class="linearicons-tablet2"></i>
                    </div>
                    <div class="contact_text">
                        <span>Phone</span>
                        <p>{{ $setting->phone_one }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END SECTION CONTACT -->

<!-- START SECTION LOCATION / MAP -->
<div class="section pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="heading_s1">
                    <h2>Our Location</h2>
                </div>
                <p class="leads">{{ $setting->address ?: 'Anupom Super Market (4th Floor), Chandona Chourasta, Gazipur' }}</p>
                @php
                    // Admin setting-এ embed code/link থাকলে সেটা, না হলে default ঠিকানার map
                    $mapEmbed = trim((string) ($setting->map_embed ?? ''));
                    $mapSrc = null;
                    if ($mapEmbed !== '') {
                        if (preg_match('/src=["\']([^"\']+)["\']/', $mapEmbed, $m)) {
                            $mapSrc = html_entity_decode($m[1]);
                        } elseif (str_starts_with($mapEmbed, 'http')) {
                            $mapSrc = $mapEmbed;
                        }
                        // শুধু Google Maps embed-ই চলবে
                        if ($mapSrc && !preg_match('#^https://(www\.)?google\.[^/]+/maps#', $mapSrc)) {
                            $mapSrc = null;
                        }
                    }
                    if (!$mapSrc) {
                        $mapSrc = 'https://www.google.com/maps?q=' . urlencode($setting->address ?: 'Anupom Super Market, Chandona Chourasta, Gazipur') . '&output=embed';
                    }
                @endphp
                <div class="ratio ratio-16x9" style="min-height:350px;">
                    <iframe src="{{ $mapSrc }}" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Our Location"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END SECTION LOCATION / MAP -->

<!-- START SECTION CONTACT -->
<div class="section pt-0">
	<div class="container">
    	<div class="row">
        	<div class="col-lg-8 mx-auto">
            	<div class="heading_s1">
                	<h2>Get In touch</h2>
                </div>
                <p class="leads">Lorem ipsum dolor sit amet, con</p>
                <div class="field_form">
                    <form method="post" name="enq">
                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                <input required placeholder="Enter Name *" id="first-name" class="form-control" name="name" type="text">
                             </div>
                            <div class="form-group col-md-6 mb-3">
                                <input required placeholder="Enter Email *" id="email" class="form-control" name="email" type="email">
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                <input required placeholder="Enter Phone No. *" id="phone" class="form-control" name="phone">
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                <input placeholder="Enter Subject" id="subject" class="form-control" name="subject">
                            </div>
                            <div class="form-group col-md-12 mb-3">
                                <textarea required placeholder="Message *" id="description" class="form-control" name="message" rows="4"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <button type="submit" title="Submit Your Message!" class="btn btn-fill-out" id="submitButton" name="submit" value="Submit">Send Message</button>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div id="alert-msg" class="alert-msg text-center"></div>
                            </div>
                        </div>
                    </form>		
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END SECTION CONTACT -->

</div>
<!-- END MAIN CONTENT -->

@include('frontend.layouts.footer')

@endsection