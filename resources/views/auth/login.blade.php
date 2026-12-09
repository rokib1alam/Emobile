<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ __('auth.login.title') }}</title>
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/custom-style.css" />
    <style>
      .social-login { margin-top: 20px; }
      .social-login-divider { text-align: center; color: #fff; font-size: 13px; margin: 0 0 12px; }
      .btn-social { display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; margin-top: 10px; }
      .btn-social i { font-size: 20px; }
      .btn-social .bxl-google { color: #db4437; }
      .btn-social .bxl-facebook { color: #3b5998; }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="left-side">
        <!--<h2 class="logo"><i class="bx bxl-xing"></i> </h2>-->
        <div style="display: flex; align-items: center; margin-top: 30px;">
            <img src="{{ $setting->logo }}" alt="Logo" style="height: 50px; width: auto;" />
        </div>

        <div class="text-left-side" style="margin-top: 20px;">
        <h2>{{ __('auth.login.welcome') }} <br /><span style="font-size: 30px;">{{ __('auth.login.to_our') }} </span> {{$seo->meta_title}}</h2>
        <p>{{$seo->	meta_description}}</p>
        </div>

        <div class="social-icons">
          <a href="#"><i class="bx bxl-facebook"></i></a>
          <a href="#"><i class="bx bxl-gmail"></i></a>
          <a href="#"><i class="bx bxl-instagram"></i></a>
          <a href="#"><i class="bx bxl-linkedin"></i></a>
        </div>
      </div>
      <div class="right-side">
        @if (session('error'))
          <div class="error-message" style="color: red; margin-bottom: 10px;">
            {{ session('error') }}
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf
          <h1>{{ __('auth.login.title') }}</h1>

          <!-- Email Input -->
          <div class="input-box">
            <input
              type="email"
              name="email"
              placeholder="{{ __('auth.login.email') }}"
              required
              value="{{ old('email') }}"
            />
            @error('email')
              <span class="error-message" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
          </div>

          <!-- Password Input -->
          <div class="input-box">
            <input
              type="password"
              name="password"
              placeholder="{{ __('auth.login.password') }}"
              required
            />
            @error('password')
              <span class="error-message" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
          </div>

          <!-- Remember Me & Forgot Password -->
          <div class="remember-forgot">
            <label>
              <input type="checkbox" name="remember" /> {{ __('auth.login.remember_me') }}
            </label>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}">{{ __('auth.login.forgot_password') }}</a>
            @endif
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn">{{ __('auth.login.login_button') }}</button>

          <!-- Social Login -->
          <div class="social-login">
            <p class="social-login-divider">{{ __('auth.social.or_continue_with') }}</p>
            <a href="{{ route('social.redirect', 'google') }}" class="btn btn-social">
              <i class="bx bxl-google"></i> {{ __('auth.social.google') }}
            </a>
            <a href="{{ route('social.redirect', 'facebook') }}" class="btn btn-social">
              <i class="bx bxl-facebook"></i> {{ __('auth.social.facebook') }}
            </a>
          </div>


          <!-- Register Link -->
          <div class="register-link">
            <p>{{ __('auth.login.no_account') }} <a href="{{ route('register') }}">{{ __('auth.login.register_here') }}</a></p>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
