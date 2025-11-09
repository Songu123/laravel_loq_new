@extends('layouts.auth')

@section('title', 'Đăng ký Học sinh - LOQ')
@section('auth-title', 'Đăng ký Học sinh')
@section('auth-subtitle', 'Tạo tài khoản học sinh cho hệ thống LOQ')

@section('auth-content')
<div data-role="student">
<form method="POST" action="{{ route('register.student.post') }}" class="auth-form">
    @csrf
    
    <!-- Name Field -->
    <div class="form-group">
        <label for="name" class="form-label">
            <i class="bi bi-person me-2"></i>Họ và tên
        </label>
        <input type="text" 
               class="form-control @error('name') is-invalid @enderror" 
               id="name" 
               name="name" 
               value="{{ old('name') }}" 
               required 
               autofocus
               placeholder="Nhập họ và tên đầy đủ">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Student ID Field -->
    <div class="form-group">
        <label for="student_id" class="form-label">
            <i class="bi bi-card-text me-2"></i>Mã học sinh
        </label>
        <input type="text" 
               class="form-control @error('student_id') is-invalid @enderror" 
               id="student_id" 
               name="student_id" 
               value="{{ old('student_id') }}" 
               required
               placeholder="HS2025001">
        @error('student_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email Field -->
    <div class="form-group">
        <label for="email" class="form-label">
            <i class="bi bi-envelope me-2"></i>Email
        </label>
        <input type="email" 
               class="form-control @error('email') is-invalid @enderror" 
               id="email" 
               name="email" 
               value="{{ old('email') }}" 
               required
               placeholder="student@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Phone Field -->
    <div class="form-group">
        <label for="phone" class="form-label">
            <i class="bi bi-telephone me-2"></i>Số điện thoại
        </label>
        <input type="tel" 
               class="form-control @error('phone') is-invalid @enderror" 
               id="phone" 
               name="phone" 
               value="{{ old('phone') }}" 
               placeholder="0123456789">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Address Field -->
    <div class="form-group">
        <label for="address" class="form-label">
            <i class="bi bi-geo-alt me-2"></i>Địa chỉ
        </label>
        <textarea class="form-control @error('address') is-invalid @enderror" 
                  id="address" 
                  name="address" 
                  rows="3"
                  placeholder="Nhập địa chỉ">{{ old('address') }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password Field -->
    <div class="form-group">
        <label for="password" class="form-label">
            <i class="bi bi-lock me-2"></i>Mật khẩu
        </label>
        <div class="password-input">
            <input type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   required
                   placeholder="Tối thiểu 6 ký tự">
            <button type="button" class="password-toggle" data-target="password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Confirm Password Field -->
    <div class="form-group">
        <label for="password_confirmation" class="form-label">
            <i class="bi bi-lock-fill me-2"></i>Xác nhận mật khẩu
        </label>
        <div class="password-input">
            <input type="password" 
                   class="form-control" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   required
                   placeholder="Nhập lại mật khẩu">
            <button type="button" class="password-toggle" data-target="password_confirmation">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary btn-auth">
        <i class="bi bi-person-plus me-2"></i>Đăng ký Học sinh
    </button>
</form>

<!-- Additional Links -->
<div class="auth-links">
    <p class="mb-3">Đã có tài khoản?</p>
    <div class="d-flex gap-2 flex-wrap justify-content-center">
        <a href="{{ route('login.student') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập Student
        </a>
        <a href="{{ route('login.teacher') }}" class="btn btn-outline-warning btn-sm">
            <i class="bi bi-mortarboard me-1"></i>Đăng nhập Teacher
        </a>
        <a href="{{ route('login.admin') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-shield-check me-1"></i>Đăng nhập Admin
        </a>
    </div>
</div>

<!-- Google OAuth -->
<div class="oauth-section">
    <div class="divider">
        <span>hoặc</span>
    </div>
    <a href="{{ route('google.redirect') }}" class="btn btn-google">
        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" width="18" height="18">
        Đăng ký với Google
    </a>
</div>
</div>

<style>
/* Student Theme Override */
[data-role="student"] .auth-background {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%),
                url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1920&h=1080&fit=crop') center/cover !important;
}

[data-role="student"] .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

[data-role="student"] .btn-primary:hover {
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4) !important;
}

[data-role="student"] .btn-outline-primary {
    color: #667eea !important;
    border-color: #667eea !important;
}

[data-role="student"] .btn-outline-primary:hover {
    background: #667eea !important;
    color: white !important;
}

[data-role="student"] .form-control:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
}

[data-role="student"] .auth-logo-mobile {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Enhanced Form Styles */
.auth-form .form-group {
    margin-bottom: 1.5rem;
}

.auth-form .form-label {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.625rem;
}

.auth-form .form-label i {
    color: #667eea;
    font-size: 1.1rem;
}

.password-input {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 0.5rem;
    transition: color 0.2s;
}

.password-toggle:hover {
    color: #667eea;
}

.auth-links {
    margin-top: 1.5rem;
    text-align: center;
}

.auth-links p {
    color: #6b7280;
    font-size: 0.95rem;
}

.auth-links .btn {
    border-radius: 50px;
    font-weight: 500;
    padding: 0.5rem 1rem;
    transition: all 0.3s;
}

.oauth-section {
    margin-top: 1.5rem;
}

.divider {
    position: relative;
    text-align: center;
    margin: 1.5rem 0;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e5e7eb;
}

.divider span {
    position: relative;
    background: white;
    padding: 0 1rem;
    color: #9ca3af;
    font-size: 0.875rem;
}

.btn-google {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    width: 100%;
    padding: 0.875rem 1.5rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    background: white;
    color: #374151;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-google:hover {
    background: #f9fafb;
    border-color: #d1d5db;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
</style>
@endsection