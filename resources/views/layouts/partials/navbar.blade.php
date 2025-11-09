<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
            <div class="brand-icon me-2">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <span class="brand-text">LOQ</span>
            <span class="brand-subtitle d-none d-sm-inline ms-2">Quiz</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Left Navigation -->
            <ul class="navbar-nav me-auto ms-lg-4">
                @auth
                    <li class="nav-item">
                        @if(Auth::user()->isAdmin())
                            <a class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}" 
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-house-door me-1"></i>
                                Dashboard
                            </a>
                        @elseif(Auth::user()->isTeacher())
                            <a class="nav-link {{ request()->routeIs('teacher.dashboard*') ? 'active' : '' }}" 
                               href="{{ route('teacher.dashboard') }}">
                                <i class="bi bi-house-door me-1"></i>
                                Dashboard
                            </a>
                        @else
                            <a class="nav-link {{ request()->routeIs('home*') ? 'active' : '' }}" 
                               href="{{ route('home') }}">
                                <i class="bi bi-house-door me-1"></i>
                                Trang chủ
                            </a>
                        @endif
                    </li>
                    @if(Auth::user()->isAdmin() || Auth::user()->isTeacher())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-file-earmark-text me-1"></i>
                                Quản lý đề thi
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-plus-circle me-2 text-success"></i>Tạo đề thi</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-list-ul me-2 text-primary"></i>Danh sách đề thi</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-question-circle me-2 text-info"></i>Ngân hàng câu hỏi</a></li>
                                @if(Auth::user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags me-2 text-warning"></i>Danh mục</a></li>
                                @endif
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-graph-up me-1"></i>
                                Báo cáo
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-bar-chart me-2 text-primary"></i>Thống kê</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-people me-2 text-success"></i>Kết quả học viên</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-download me-2 text-info"></i>Xuất báo cáo</a></li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right Navigation -->
            <ul class="navbar-nav align-items-lg-center">
                @auth
                    <!-- Notifications -->
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link position-relative notification-bell" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="notification-badge">3</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow notification-dropdown" style="min-width: 320px;">
                            <li class="dropdown-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Thông báo</span>
                                <span class="badge bg-primary rounded-pill">3</span>
                            </li>
                            <li><hr class="dropdown-divider m-0"></li>
                            <li>
                                <a class="dropdown-item notification-item" href="#">
                                    <div class="d-flex">
                                        <div class="notification-icon bg-success bg-opacity-10 text-success">
                                            <i class="bi bi-check-circle"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="mb-1 small fw-semibold">Có 3 bài thi mới cần chấm</p>
                                            <small class="text-muted">5 phút trước</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item notification-item" href="#">
                                    <div class="d-flex">
                                        <div class="notification-icon bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-person-check"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="mb-1 small fw-semibold">Nguyễn Văn A đã hoàn thành bài thi</p>
                                            <small class="text-muted">1 giờ trước</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider m-0"></li>
                            <li><a class="dropdown-item text-center text-primary fw-semibold py-2" href="#">Xem tất cả</a></li>
                        </ul>
                    </li>

                    <!-- User Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-menu-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar me-2">
                                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="d-none d-md-inline fw-semibold">{{ Str::limit(Auth::user()->name ?? 'User', 15) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow" style="min-width: 240px;">
                            <li class="dropdown-header">
                                <div class="fw-bold">{{ Auth::user()->name ?? 'User' }}</div>
                                <small class="text-muted">{{ Auth::user()->email ?? 'user@example.com' }}</small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2 text-primary"></i>Hồ sơ cá nhân</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2 text-secondary"></i>Cài đặt</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-question-circle me-2 text-info"></i>Trợ giúp</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <!-- Guest Navigation -->
                    <li class="nav-item me-2">
                        <a class="nav-link btn-nav-outline" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Đăng nhập
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-nav-primary" href="{{ route('register.student') }}">
                            <i class="bi bi-person-plus me-1"></i>
                            Đăng ký
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<style>
/* Navbar Styles */
.navbar {
    padding: 0.75rem 0;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95) !important;
    z-index: 1030;
}

/* Body padding to prevent content from hiding under fixed navbar */
body {
    padding-top: 76px;
}

/* Brand Styles */
.brand-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.brand-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 1.5rem;
    font-weight: 700;
}

.brand-subtitle {
    color: #6c757d;
    font-weight: 500;
}

/* Nav Links */
.nav-link {
    color: #495057 !important;
    font-weight: 500;
    padding: 0.5rem 1rem !important;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: #f8f9fa;
    color: #667eea !important;
}

.nav-link.active {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667eea !important;
}

/* Dropdown Menus */
.dropdown-menu {
    margin-top: 0.5rem;
    border-radius: 12px;
    padding: 0.5rem;
}

.dropdown-item {
    border-radius: 8px;
    padding: 0.625rem 1rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: #f8f9fa;
}

/* Notification Bell */
.notification-bell {
    position: relative;
}

.notification-badge {
    position: absolute;
    top: 5px;
    right: 8px;
    width: 18px;
    height: 18px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    border-radius: 50%;
    font-size: 0.65rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

.notification-dropdown {
    max-height: 400px;
    overflow-y: auto;
}

.notification-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f1f3f5;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

/* User Avatar */
.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.user-menu-toggle {
    padding: 0.25rem 0.75rem !important;
    border-radius: 50px !important;
}

.user-menu-toggle:hover {
    background: #f8f9fa !important;
}

/* Guest Buttons */
.btn-nav-outline {
    padding: 0.5rem 1.25rem !important;
    border: 2px solid #e5e7eb !important;
    border-radius: 50px !important;
    font-weight: 600 !important;
}

.btn-nav-outline:hover {
    background: #f8f9fa !important;
    border-color: #667eea !important;
    color: #667eea !important;
}

.btn-nav-primary {
    padding: 0.5rem 1.25rem !important;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border-radius: 50px !important;
    color: white !important;
    font-weight: 600 !important;
}

.btn-nav-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

/* Navbar Toggler */
.navbar-toggler:focus {
    box-shadow: none;
}

/* Responsive */
@media (max-width: 991.98px) {
    .brand-icon {
        width: 36px;
        height: 36px;
        font-size: 1.125rem;
    }
    
    .brand-text {
        font-size: 1.25rem;
    }
    
    .btn-nav-outline,
    .btn-nav-primary {
        display: block;
        width: 100%;
        margin: 0.25rem 0;
    }
}
</style>