@extends('layouts.auth')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center" style="flex: 1; padding: 20px;">
    <div class="row justify-content-center w-100" style="max-width: 1500px;">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: var(--border-radius);">
                <div class="card-header text-center bg-primary text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0; padding: 40px;">
                    <h3 class="mb-0" style="font-size: 40px;"><i class="fas fa-sign-in-alt" style="font-size: 40px;"></i> {{ __('Đăng nhập') }}</h3>
                </div>

                <div class="card-body" style="padding: 60px;">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <label for="email" class="form-label" style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">{{ __('Email') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="{{ __('Nhập email của bạn') }}" style="font-size: 18px; padding: 15px; height: auto; border-radius: 10px;">

                            @error('email')
                                <span class="invalid-feedback" role="alert" style="font-size: 16px;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <label for="password" class="form-label" style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">{{ __('Mật khẩu') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="{{ __('Nhập mật khẩu của bạn') }}" style="font-size: 18px; padding: 15px; height: auto; border-radius: 10px;">

                            @error('password')
                                <span class="invalid-feedback" role="alert" style="font-size: 16px;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4 form-check" style="margin-bottom: 30px;">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="width: 20px; height: 20px; margin-right: 10px;">
                            <label class="form-check-label" for="remember" style="font-size: 18px;">
                                {{ __('Ghi nhớ đăng nhập') }}
                            </label>
                        </div>

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill" style="font-size: 22px; padding: 20px;">
                                <i class="fas fa-sign-in-alt me-2" style="font-size: 22px;"></i> {{ __('Đăng nhập') }}
                            </button>
                        </div>

                        <div class="text-center" style="margin-top: 20px;">
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none" href="{{ route('password.request') }}" style="font-size: 18px;">
                                    {{ __('Quên mật khẩu?') }}
                                </a>
                            @endif
                        </div>

                        <hr class="my-4" style="margin: 30px 0; border-top: 2px solid #dee2e6;">

                        <div class="text-center" style="margin-top: 20px;">
                            <p class="mb-0" style="font-size: 18px;">{{ __('Chưa có tài khoản?') }} 
                                <a href="{{ route('register') }}" class="text-primary text-decoration-none font-weight-bold" style="font-size: 20px;">
                                    {{ __('Đăng ký ngay') }}
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
