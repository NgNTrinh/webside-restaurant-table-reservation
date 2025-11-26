@extends('layouts.app')

@section('content')
<div class="card" style="border: none; box-shadow: var(--shadow-md);">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px 12px 0 0;">
        <h3 class="card-title mb-0 text-white">
            <i class="fas fa-users-cog me-2"></i>Quản lý tài khoản
        </h3>
    </div>
    <div class="card-body" style="padding: 1.5rem;">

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

        <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
            <table class="table table-hover align-middle mb-0" style="margin-bottom: 0;">
                <thead style="background: var(--light-bg);">
                    <tr>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">#</th>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Tên</th>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Email</th>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Quyền</th>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Số nhà hàng</th>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Ngày tạo</th>
                        <th style="padding: 1rem; font-weight: 600; color: var(--text-primary); text-align: center;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr style="border-bottom: 1px solid var(--border-color); transition: all 0.2s;">
                            <td style="padding: 1rem;">
                                <span class="badge" style="background: var(--primary-color); color: white; padding: 0.4rem 0.8rem; border-radius: 6px; font-weight: 500;">
                                    #{{ $user->id }}
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-size: 0.9rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 500; color: var(--text-primary);">{{ $user->name }}</div>
                                        @if($user->id === auth()->id())
                                            <small class="text-muted">(Tài khoản của bạn)</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <i class="fas fa-envelope me-1 text-info"></i>
                                <span style="font-size: 0.9rem;">{{ $user->email }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                @php
                                    $roleColors = [
                                        'admin' => ['bg' => '#fee2e2', 'text' => '#991b1b', 'icon' => 'fa-user-shield', 'label' => 'Quản trị viên'],
                                        'restaurant' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'icon' => 'fa-store', 'label' => 'Nhà hàng'],
                                        'customer' => ['bg' => '#f3f4f6', 'text' => '#374151', 'icon' => 'fa-user', 'label' => 'Khách hàng'],
                                    ];
                                    $role = $user->role ?? 'customer';
                                    $color = $roleColors[$role] ?? $roleColors['customer'];
                                @endphp
                                <span class="badge" style="background: {{ $color['bg'] }}; color: {{ $color['text'] }}; padding: 0.4rem 0.8rem; border-radius: 6px; font-weight: 500;">
                                    <i class="fas {{ $color['icon'] }} me-1"></i>{{ $color['label'] }}
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                @if($user->restaurants && $user->restaurants->count() > 0)
                                    <span class="badge" style="background: #e0e7ff; color: #6366f1; padding: 0.4rem 0.8rem; border-radius: 6px;">
                                        <i class="fas fa-store me-1"></i>{{ $user->restaurants->count() }} nhà hàng
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="padding: 1rem;">
                                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                                    <div><i class="fas fa-calendar me-1"></i>{{ $user->created_at->format('d/m/Y') }}</div>
                                    <div><i class="fas fa-clock me-1"></i>{{ $user->created_at->format('H:i') }}</div>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('users.show', $user->id) }}" 
                                       class="btn btn-sm btn-info rounded" 
                                       style="padding: 0.4rem 0.8rem; border: none; box-shadow: var(--shadow-sm);">
                                        <i class="fas fa-eye me-1"></i>Chi tiết
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded" 
                                                    style="padding: 0.4rem 0.8rem; border: none; box-shadow: var(--shadow-sm);"
                                                    onclick="return confirm('Bạn chắc chắn muốn xóa tài khoản này?')">
                                                <i class="fas fa-trash me-1"></i>Xóa
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 3rem; text-align: center; color: var(--text-secondary);">
                                <i class="fas fa-inbox fa-3x mb-3" style="opacity: 0.3;"></i>
                                <div style="font-size: 1.1rem;">Chưa có tài khoản nào</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    .table tbody tr:hover {
        background-color: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
</style>
@endsection

