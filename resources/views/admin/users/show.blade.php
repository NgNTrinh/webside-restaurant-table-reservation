@extends('layouts.app')

@section('content')
<div class="card" style="border: none; box-shadow: var(--shadow-md);">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px 12px 0 0;">
        <h3 class="card-title mb-0 text-white">
            <i class="fas fa-user-circle me-2"></i>Chi tiết tài khoản #{{ $user->id }}
        </h3>
    </div>
    <div class="card-body" style="padding: 2rem;">
        
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- Thông tin tài khoản -->
            <div class="col-md-6">
                <div class="card h-100" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-user me-2"></i>Thông tin tài khoản
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        <div class="text-center mb-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <h4 style="font-weight: 600; color: var(--text-primary);">{{ $user->name }}</h4>
                            @if($user->id === auth()->id())
                                <span class="badge bg-warning">Tài khoản của bạn</span>
                            @endif
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-envelope me-2 text-primary"></i>Email
                            </div>
                            <div style="font-weight: 500; color: var(--text-primary);">
                                {{ $user->email }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-calendar me-2 text-primary"></i>Ngày tạo
                            </div>
                            <div style="font-weight: 500; color: var(--text-primary);">
                                {{ $user->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        <div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-clock me-2 text-primary"></i>Cập nhật lần cuối
                            </div>
                            <div style="font-weight: 500; color: var(--text-primary);">
                                {{ $user->updated_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quyền và cập nhật -->
            <div class="col-md-6">
                <div class="card h-100" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none; border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-user-shield me-2"></i>Quyền truy cập
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        <div class="mb-4">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                                Quyền hiện tại:
                            </div>
                            @php
                                $roleColors = [
                                    'admin' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'icon' => 'fa-user-shield', 'label' => 'Quản trị viên'],
                                    'restaurant' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'icon' => 'fa-store', 'label' => 'Nhà hàng'],
                                    'customer' => ['bg' => '#f3f4f6', 'text' => '#374151', 'icon' => 'fa-user', 'label' => 'Khách hàng'],
                                ];
                                $currentRole = $user->role ?? 'customer';
                                $color = $roleColors[$currentRole] ?? $roleColors['customer'];
                            @endphp
                            <span class="badge" style="background: {{ $color['bg'] }}; color: {{ $color['text'] }}; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; font-size: 1rem;">
                                <i class="fas {{ $color['icon'] }} me-2"></i>{{ $color['label'] }}
                            </span>
                        </div>

                        @if($user->id !== auth()->id())
                            <form action="{{ route('users.updateRole', $user->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label for="role" style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.5rem; display: block;">
                                        <i class="fas fa-edit me-1"></i>Cập nhật quyền:
                                    </label>
                                    <select name="role" id="role" class="form-select" style="border-radius: 8px; border: 1px solid var(--border-color); padding: 0.6rem;">
                                        <option value="customer" {{ $currentRole === 'customer' ? 'selected' : '' }}>Khách hàng</option>
                                        <option value="restaurant" {{ $currentRole === 'restaurant' ? 'selected' : '' }}>Nhà hàng</option>
                                        <option value="admin" {{ $currentRole === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100" style="padding: 0.6rem; border-radius: 8px; border: none; box-shadow: var(--shadow-sm);">
                                    <i class="fas fa-save me-2"></i>Cập nhật quyền
                                </button>
                            </form>
                        @else
                            <div class="alert alert-warning" style="border-radius: 8px; margin-bottom: 0;">
                                <i class="fas fa-info-circle me-2"></i>Bạn không thể thay đổi quyền của chính mình.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Cập nhật thông tin -->
        <div class="card mt-4" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
            <div class="card-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border: none; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-edit me-2"></i>Cập nhật thông tin tài khoản
                </h5>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label" style="font-weight: 500; color: var(--text-primary);">
                                <i class="fas fa-user me-1"></i>Tên
                            </label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                   style="border-radius: 8px; border: 1px solid var(--border-color); padding: 0.6rem;">
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label" style="font-weight: 500; color: var(--text-primary);">
                                <i class="fas fa-envelope me-1"></i>Email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   style="border-radius: 8px; border: 1px solid var(--border-color); padding: 0.6rem;">
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label" style="font-weight: 500; color: var(--text-primary);">
                                <i class="fas fa-lock me-1"></i>Mật khẩu mới (để trống nếu không đổi)
                            </label>
                            <input type="password" class="form-control" id="password" name="password"
                                   style="border-radius: 8px; border: 1px solid var(--border-color); padding: 0.6rem;">
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label" style="font-weight: 500; color: var(--text-primary);">
                                <i class="fas fa-lock me-1"></i>Xác nhận mật khẩu
                            </label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                   style="border-radius: 8px; border: 1px solid var(--border-color); padding: 0.6rem;">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.5rem; border-radius: 8px; border: none; box-shadow: var(--shadow-sm);">
                            <i class="fas fa-save me-2"></i>Cập nhật thông tin
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danh sách nhà hàng (nếu có) -->
        @if($user->restaurants && $user->restaurants->count() > 0)
        <div class="card mt-4" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-store me-2"></i>Danh sách nhà hàng ({{ $user->restaurants->count() }})
                </h5>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: var(--light-bg);">
                            <tr>
                                <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">#</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Tên nhà hàng</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Địa chỉ</th>
                                <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->restaurants as $index => $restaurant)
                                <tr style="border-bottom: 1px solid var(--border-color);">
                                    <td style="padding: 1rem;">{{ $index + 1 }}</td>
                                    <td style="padding: 1rem;">
                                        <div style="font-weight: 500; color: var(--text-primary);">
                                            {{ $restaurant->title }}
                                        </div>
                                    </td>
                                    <td style="padding: 1rem; color: var(--text-secondary);">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $restaurant->address }}
                                    </td>
                                    <td style="padding: 1rem; color: var(--text-secondary); font-size: 0.85rem;">
                                        {{ $restaurant->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('users.index') }}" class="btn btn-secondary rounded" style="padding: 0.6rem 1.5rem; box-shadow: var(--shadow-sm);">
                <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
            </a>
        </div>
    </div>
</div>
@endsection

