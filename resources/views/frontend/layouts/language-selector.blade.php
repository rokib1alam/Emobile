{{-- ভাষা বদলানোর সিলেক্টর — হেডারে দেখাবে (৫ ভাষা) --}}
@php $currentLocale = app()->getLocale(); @endphp
<li class="dropdown">
    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" title="{{ __('site.nav.language') }}">
        <i class="ti-world"></i> <span>{{ config('app.available_locales')[$currentLocale] ?? strtoupper($currentLocale) }}</span>
    </a>
    <div class="dropdown-menu dropdown-menu-end">
        @foreach(config('app.available_locales', ['en' => 'English']) as $code => $name)
            <a class="dropdown-item nav-link nav_item {{ $code === $currentLocale ? 'active' : '' }}" href="{{ route('language.switch', $code) }}">{{ $name }}</a>
        @endforeach
    </div>
</li>
