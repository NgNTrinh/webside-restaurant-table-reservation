@extends('layouts.auth')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center" style="flex: 1; padding: 20px;">
    <div class="row justify-content-center w-100" style="max-width: 1500px;">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: var(--border-radius);">
                <div class="card-header text-center bg-primary text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0; padding: 40px;">
                    <h3 class="mb-0" style="font-size: 40px;"><i class="fas fa-user-plus" style="font-size: 40px;"></i> {{ __('Đăng ký') }}</h3>
                </div>

                <div class="card-body" style="padding: 60px;">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <label for="name" class="form-label" style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">{{ __('Họ và tên') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="{{ __('Nhập họ và tên của bạn') }}" style="font-size: 18px; padding: 15px; height: auto; border-radius: 10px;">

                            @error('name')
                                <span class="invalid-feedback" role="alert" style="font-size: 16px;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <label for="email" class="form-label" style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">{{ __('Email') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="{{ __('Nhập email của bạn') }}" style="font-size: 18px; padding: 15px; height: auto; border-radius: 10px;">

                            @error('email')
                                <span class="invalid-feedback" role="alert" style="font-size: 16px;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <label for="password" class="form-label" style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">{{ __('Mật khẩu') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ __('Nhập mật khẩu (tối thiểu 8 ký tự)') }}" style="font-size: 18px; padding: 15px; height: auto; border-radius: 10px;">

                            @error('password')
                                <span class="invalid-feedback" role="alert" style="font-size: 16px;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <label for="password-confirm" class="form-label" style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">{{ __('Xác nhận mật khẩu') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('Nhập lại mật khẩu') }}" style="font-size: 18px; padding: 15px; height: auto; border-radius: 10px;">
                        </div>

                        <div class="mb-4" style="margin-bottom: 30px;">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill" style="font-size: 22px; padding: 20px;">
                                <i class="fas fa-user-plus me-2" style="font-size: 22px;"></i> {{ __('Đăng ký') }}
                            </button>
                        </div>

                        <hr class="my-4" style="margin: 30px 0; border-top: 2px solid #dee2e6;">

                        <div class="text-center" style="margin-top: 20px;">
                            <p class="mb-0" style="font-size: 18px;">{{ __('Đã có tài khoản?') }} 
                                <a href="{{ route('login') }}" class="text-primary text-decoration-none font-weight-bold" style="font-size: 20px;">
                                    {{ __('Đăng nhập ngay') }}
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
