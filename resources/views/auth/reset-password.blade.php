<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ __('auth.reset.title') }}</title>
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/custom-style.css" />
  </head>
  <body>
    <div class="container">
      <div class="left-side">
        <div style="display: flex; align-items: center; margin-top: 30px;">
            <img src="{{ $setting->logo }}" alt="Logo" style="height: 50px; width: auto;" />
        </div>

        <div class="text-left-side">
          <h2>{{ __('auth.reset.title') }} <br /><span style="font-size: 30px;">{{$seo->meta_title}}!</span></h2>
          <p>{{ __('auth.reset.create_new') }}</p>
        </div>

        <div class="social-icons">
          <a href="#"><i class="bx bxl-facebook"></i></a>
          <a href="#"><i class="bx bxl-gmail"></i></a>
          <a href="#"><i class="bx bxl-instagram"></i></a>
          <a href="#"><i class="bx bxl-linkedin"></i></a>
        </div>
      </div>
      <div class="right-side">
        @if (session('status'))
          <div class="success-message" style="color: green; margin-bottom: 10px;">
            {{ session('status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          @method('PUT')
            
          <h1>{{ __('auth.reset.title') }}</h1>

          <!-- Token (Hidden Input) -->
          <input type="hidden" name="token" value="{{ $request->route('token') }}">

          <!-- Email Input -->
          <div class="input-box">
            <input
              type="email"
              name="email"
              placeholder="{{ __('auth.reset.email') }}"
              required
              value="{{ old('email', $request->email) }}"
            />
            @error('email')
              <span class="error-message" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
          </div>

          <!-- New Password Input -->
          <div class="input-box">
            <input
              type="password"
              name="password"
              placeholder="{{ __('auth.reset.new_password') }}"
              required
            />
            @error('password')
              <span class="error-message" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
          </div>

          <!-- Confirm Password Input -->
          <div class="input-box">
            <input
              type="password"
              name="password_confirmation"
              placeholder="{{ __('auth.reset.confirm_password') }}"
              required
            />
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn">{{ __('auth.reset.reset_button') }}</button>

          <!-- Back to Login Link -->
          <div class="register-link">
            <p>{{ __('auth.reset.remember_password') }} <a href="{{ route('login') }}">{{ __('auth.reset.back_login') }}</a></p>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
