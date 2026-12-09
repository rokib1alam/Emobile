<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ __('auth.forgot.title') }}</title>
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
          <h2>{{ __('auth.forgot.title') }} <br /><span style="font-size: 30px;">{{ __('auth.forgot.no_worries') }}</span></h2>
          <p>{{ __('auth.forgot.reset_link_info') }}</p>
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

        <form method="POST" action="{{ route('password.email') }}">
          @csrf
          <h1>{{ __('auth.forgot.title') }}</h1>

          <!-- Email Input -->
          <div class="input-box">
            <input
              type="email"
              name="email"
              placeholder="{{ __('auth.forgot.email') }}"
              required
              value="{{ old('email') }}"
            />
            @error('email')
              <span class="error-message" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn">{{ __('auth.forgot.send_link') }}</button>

          <!-- Back to Login Link -->
          <div class="register-link">
            <p>{{ __('auth.forgot.remember_password') }} <a href="{{ route('login') }}">{{ __('auth.forgot.back_login') }}</a></p>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
