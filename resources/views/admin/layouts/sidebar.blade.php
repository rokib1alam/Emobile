
<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('admin.dashboard') }}" class="b-brand text-primary">
                <!-- Change your logo from here -->
                <img src="{{ url($setting->logo) }}" alt="logo image" class="logo-lg" style="max-width: 150px; max-height: 50px;">
                <span class="badge bg-primary rounded-pill ms-2 theme-version">{{ $seo->meta_title }} </span>
            </a>
        </div>

        <div class="card pc-user-card">
            <div class="card-body">
                <div class="nav-user-image">
                    <a data-bs-toggle="collapse" href="#navuserlink">
                        <img
                            src="{{ asset(Auth::user()->image) }}"
                            alt="user-image"
                            class="user-avtar rounded-circle"
                        />

                    </a>
                </div>
                <div class="pc-user-collpsed collapse" id="navuserlink">
                    <h4 class="mb-0">{{Auth::user()->name}}</h4><span>{{ __('admin.administrator') }}</span>
                    <ul>
                        <li><a href="{{ route('admin.profile') }}" class="pc-user-links"><i class="ph-duotone ph-user"></i> <span>{{ __('admin.my_account') }}</span></a>
                        </li>
                        <li>
                            <a href="{{ route('admin.logout') }}"  class="pc-user-links" id="logout" ><i class="ph-duotone ph-power"></i> <span>{{ __('admin.logout') }}</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item pc-caption"><label>{{ __('admin.navigation') }}</label></li>
                <li class="pc-item pc-hasmenu"><a href="{{ route('admin.dashboard') }}" class="pc-link">
                        <span class="pc-micon"><i class="ph-duotone ph-gauge"></i> </span>
                        <span class="pc-mtext">{{ __('admin.dashboard') }}</span>
                        <span class="pc-arrow"></span></a>
                </li>
                @role('superadmin|admin')  {{-- Only show to superadmin and admin --}}

                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-book"></i></span>
                        <span class="pc-mtext">{{ __('admin.main_page') }}</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        @can('view about')
                            <li class="pc-item"><a class="pc-link" href="{{ route('about.index') }}">{{ __('admin.about_us') }}</a></li>
                        @endcan

                        @can('view slider')
                            <li class="pc-item"><a class="pc-link" href="{{ route('slider.index') }}">{{ __('admin.slider_info') }}</a></li>
                        @endcan
                        @can('view choose_us')
                            <li class="pc-item"><a class="pc-link" href="{{ route('choose-us.index') }}">{{ __('admin.why_choose_us') }}</a></li>
                        @endcan
                        @can('view contact_messages')
                            <li class="pc-item"><a class="pc-link" href="{{ route('contactus.index') }}">{{ __('admin.contact_us') }}</a></li>
                        @endcan
                        @can('view faq')
                            <li class="pc-item"><a class="pc-link" href="{{ route('faq.index') }}">{{ __('admin.faq') }}</a></li>
                        @endcan
                    </ul>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-book"></i></span>
                        <span class="pc-mtext">{{ __('admin.manage_product') }}</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>

                    <ul class="pc-submenu">
                        @can('view product')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('product.index')}}">{{ __('admin.products') }}</a>
                            </li>
                        @endcan
                        @can('view category')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('category.index')}}">{{ __('admin.categories') }}</a>
                            </li>
                        @endcan
                        @can('view subcategory')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('subcategory.index')}}">{{ __('admin.subcategories') }}</a>
                            </li>
                        @endcan
                        @can('view childcategory')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('childcategory.index')}}">{{ __('admin.childcategories') }}</a>
                            </li>
                        @endcan
                        @can('view ads')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('ads.index')}}">{{ __('admin.ads_manager') }}</a>
                            </li>
                        @endcan
                        @can('view brand')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('brand.index')}}">{{ __('admin.brand') }}</a>
                            </li>
                        @endcan
                        @can('view pickuppoint')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('pickuppoint.index')}}">{{ __('admin.pickup_point') }}</a>
                            </li>
                        @endcan
                        @can('view campaing')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('campaing.index')}}">{{ __('admin.campaign') }}</a>
                            </li>
                        @endcan
                        @can('view coupon')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('coupon.index')}}">{{ __('admin.coupon') }}</a>
                            </li>
                        @endcan
                        @can('view brand')
                            <li class="pc-item"><a class="pc-link"
                                href="{{route('warehouse.index')}}">{{ __('admin.warehouse') }}</a>
                            </li>
                        @endcan
                        </ul>

                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="{{ route('permissions.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="fa fa-users-cog"></i></span>
                        <span class="pc-mtext">{{ __('admin.roles_permissions') }}</span>
                    </a>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-settings"></i></span>
                        <span class="pc-mtext">{{ __('admin.setting') }}</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="{{ route('seo.index') }}">{{ __('admin.seo_setting') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('website.index') }}">{{ __('admin.website_setting') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('page.index') }}">{{ __('admin.page_management') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('smtp.index') }}">{{ __('admin.smtp_setting') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('bkash.index') }}">{{ __('admin.bkash_setting') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('steadfast.index') }}">{{ __('admin.steadfast_setting') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('registered-admins.index') }}">{{ __('admin.registered_admin') }}</a></li>
                    </ul>
                </li>

                @endrole

            </ul>
            {{-- <div class="card nav-action-card">
                <div class="card-body">
                    <h5 class="text-white">Help Center</h5>
                    <p class="text-white text-opacity-75">Please contact us for more questions.</p><a
                        target="_blank" href="https://phoenixcoded.authordesk.app/" class="btn btn-primary">Go to
                        help Center</a>
                </div>
            </div> --}}
        </div>
    </div>
</nav>
