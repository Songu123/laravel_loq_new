@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('body-class', 'teacher-dashboard-page')

@push('styles')
<link href="{{ asset('css/theme-colors.css') }}" rel="stylesheet">
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/teacher-theme.css') }}" rel="stylesheet">
<style>
/* Modern Color Palette - Professional & Eye-catching */
:root {
    --primary-gradient-start: #667eea;
    --primary-gradient-end: #764ba2;
    --accent-color: #f093fb;
    --success-color: #4ade80;
    --warning-color: #fbbf24;
    --danger-color: #f87171;
    --info-color: #60a5fa;
    --sidebar-bg-start: #1e1b4b;
    --sidebar-bg-end: #312e81;
    --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

/* Ẩn navbar cho teacher dashboard */
body.teacher-dashboard-page nav.navbar {
    display: none !important;
}

/* Adjust main content to take full height */
body.teacher-dashboard-page .main-content {
    min-height: 100vh;
    padding: 0;
}

/* Hide footer for teacher dashboard */
body.teacher-dashboard-page footer {
    display: none !important;
}

/* Modern Gradient Sidebar */
.teacher-dashboard-wrapper .sidebar {
    background: linear-gradient(180deg, var(--sidebar-bg-start) 0%, var(--sidebar-bg-end) 100%);
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
}

.teacher-dashboard-wrapper .sidebar-brand {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.teacher-dashboard-wrapper .sidebar-brand i {
    color: var(--accent-color);
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 2px 4px rgba(240, 147, 251, 0.3));
}

/* Modern Navigation Links */
.teacher-dashboard-wrapper .sidebar .nav-link {
    color: rgba(255, 255, 255, 0.75);
    font-weight: 500;
    font-size: 0.95rem;
    border-radius: 12px;
    margin: 0.25rem 0.75rem;
    padding: 0.85rem 1rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.teacher-dashboard-wrapper .sidebar .nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.5s;
}

.teacher-dashboard-wrapper .sidebar .nav-link:hover::before {
    left: 100%;
}

.teacher-dashboard-wrapper .sidebar .nav-link i {
    color: rgba(255, 255, 255, 0.85);
    font-size: 1.15rem;
    margin-right: 0.75rem;
}

.teacher-dashboard-wrapper .sidebar .nav-link span {
    color: rgba(255, 255, 255, 0.9);
}

.teacher-dashboard-wrapper .sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.teacher-dashboard-wrapper .sidebar .nav-link:hover i,
.teacher-dashboard-wrapper .sidebar .nav-link:hover span {
    color: #ffffff;
}

.teacher-dashboard-wrapper .sidebar .nav-link.active {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.teacher-dashboard-wrapper .sidebar .nav-link.active i {
    color: #ffffff;
}

.teacher-dashboard-wrapper .sidebar .nav-link.active span {
    color: #ffffff;
    font-weight: 600;
}

/* Section Headers */
.teacher-dashboard-wrapper .nav-section-header {
    color: rgba(255, 255, 255, 0.5);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-size: 0.7rem;
    opacity: 1;
    padding: 0 1.5rem;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
}

/* Modern Topbar */
.teacher-dashboard-wrapper .topbar {
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border-bottom: 1px solid #e5e7eb;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    backdrop-filter: blur(10px);
}

/* Breadcrumb styling */
.teacher-dashboard-wrapper .breadcrumb {
    background: transparent;
    margin: 0;
    padding: 0;
}

.teacher-dashboard-wrapper .breadcrumb-item a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}

.teacher-dashboard-wrapper .breadcrumb-item a:hover {
    color: #764ba2;
}

.teacher-dashboard-wrapper .breadcrumb-item.active {
    color: #6b7280;
    font-weight: 600;
}

/* Content base - Modern Background */
.teacher-dashboard-wrapper .dashboard-content {
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    color: #1f2937;
}

.teacher-dashboard-wrapper .dashboard-content h1,
.teacher-dashboard-wrapper .dashboard-content h2,
.teacher-dashboard-wrapper .dashboard-content h3,
.teacher-dashboard-wrapper .dashboard-content h4,
.teacher-dashboard-wrapper .dashboard-content h5 {
    color: #1e293b;
    font-weight: 700;
}

/* Modern Cards */
.teacher-dashboard-wrapper .card {
    border: none;
    border-radius: 16px;
    box-shadow: var(--card-shadow);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
    background: #ffffff;
}

.teacher-dashboard-wrapper .card:hover {
    box-shadow: var(--card-shadow-hover);
    transform: translateY(-2px);
}

.teacher-dashboard-wrapper .card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    border-bottom: 2px solid #e5e7eb;
    padding: 1.25rem 1.5rem;
    font-weight: 700;
    color: #1e293b;
    font-size: 1.1rem;
}

.teacher-dashboard-wrapper .card-body {
    padding: 1.5rem;
}

/* Modern Buttons */
.teacher-dashboard-wrapper .btn {
    border-radius: 10px;
    font-weight: 600;
    padding: 0.65rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    position: relative;
    overflow: hidden;
}

.teacher-dashboard-wrapper .btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.teacher-dashboard-wrapper .btn:hover::before {
    width: 300px;
    height: 300px;
}

.teacher-dashboard-wrapper .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.teacher-dashboard-wrapper .btn-primary:hover {
    box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    transform: translateY(-2px);
}

.teacher-dashboard-wrapper .btn-success {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(74, 222, 128, 0.3);
}

.teacher-dashboard-wrapper .btn-success:hover {
    box-shadow: 0 6px 16px rgba(74, 222, 128, 0.4);
    transform: translateY(-2px);
}

.teacher-dashboard-wrapper .btn-warning {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
}

.teacher-dashboard-wrapper .btn-danger {
    background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(248, 113, 113, 0.3);
}

.teacher-dashboard-wrapper .btn-secondary {
    background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
    color: #374151;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.teacher-dashboard-wrapper .btn-outline-primary {
    color: #667eea;
    border: 2px solid #667eea;
    background: transparent;
}

/* Dropdown Menu Styling */
.dropdown-menu {
    display: none !important; /* Ẩn mặc định */
    position: absolute;
    z-index: 1000;
    min-width: 10rem;
    padding: 0.5rem 0;
    margin: 0.125rem 0 0;
    background-color: #fff;
    border: 1px solid rgba(0, 0, 0, 0.15);
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.dropdown-menu.show {
    display: block !important; /* CHỈ hiển thị khi có class show */
}

.dropdown-menu-end {
    right: 0;
    left: auto;
}

.dropdown-item {
    display: block;
    width: 100%;
    padding: 0.5rem 1rem;
    clear: both;
    font-weight: 400;
    color: #212529;
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    transition: all 0.2s ease;
}

.dropdown-item:hover,
.dropdown-item:focus {
    color: #1e293b;
    background-color: #f8f9fa;
}

.dropdown-divider {
    height: 0;
    margin: 0.5rem 0;
    overflow: hidden;
    border-top: 1px solid #e5e7eb;
}

.dropdown-header {
    display: block;
    padding: 0.5rem 1rem;
    margin-bottom: 0;
    font-size: 0.875rem;
    color: #6c757d;
    white-space: nowrap;
}

.user-avatar-small {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.teacher-dashboard-wrapper .btn-outline-primary:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #ffffff;
    border-color: transparent;
}

/* Modern Badges */
.teacher-dashboard-wrapper .badge {
    padding: 0.5rem 0.85rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.8rem;
    letter-spacing: 0.02em;
}

.teacher-dashboard-wrapper .badge-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.teacher-dashboard-wrapper .badge-success {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
}

.teacher-dashboard-wrapper .badge-warning {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
}

.teacher-dashboard-wrapper .badge-danger {
    background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
}

.teacher-dashboard-wrapper .badge-info {
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
}

/* User Info Styling */
.teacher-dashboard-wrapper .sidebar .user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    border: 3px solid rgba(255, 255, 255, 0.2);
}

.teacher-dashboard-wrapper .user-name {
    color: #ffffff;
    font-weight: 600;
}

.teacher-dashboard-wrapper .user-role {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.8rem;
}

/* Topbar User Avatar */
.user-avatar-small {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    border: 2px solid rgba(102, 126, 234, 0.2);
}

/* Dropdown Menus */
.topbar .dropdown-menu {
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    border-radius: 14px;
    padding: 0.75rem;
    min-width: 220px;
    margin-top: 0.5rem;
}

.topbar .dropdown-item {
    border-radius: 10px;
    padding: 0.65rem 1rem;
    transition: all 0.2s ease;
    font-weight: 500;
    color: #374151;
}

.topbar .dropdown-item:hover {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #667eea;
    transform: translateX(4px);
}

.topbar .dropdown-item i {
    width: 20px;
    color: #667eea;
}

.topbar .dropdown-header {
    font-size: 0.85rem;
    color: #6b7280;
    padding: 0.5rem 1rem;
    font-weight: 700;
}

.topbar .dropdown-divider {
    margin: 0.5rem 0;
    border-top: 1px solid #e5e7eb;
}

/* User Actions Dropdown */
.user-actions .dropdown-menu {
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    border-radius: 14px;
    padding: 0.75rem;
    min-width: 200px;
}

.user-actions .dropdown-item {
    border-radius: 10px;
    padding: 0.65rem 1rem;
    transition: all 0.2s ease;
    color: #374151;
    font-weight: 500;
}

.user-actions .dropdown-item:hover {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #667eea;
    transform: translateX(4px);
}

/* Form Controls */
.teacher-dashboard-wrapper .form-control,
.teacher-dashboard-wrapper .form-select {
    border-radius: 10px;
    border: 2px solid #e5e7eb;
    padding: 0.65rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.teacher-dashboard-wrapper .form-control:focus,
.teacher-dashboard-wrapper .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

/* Tables */
.teacher-dashboard-wrapper .table {
    border-radius: 12px;
    overflow: hidden;
}

.teacher-dashboard-wrapper .table thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #ffffff;
}

.teacher-dashboard-wrapper .table thead th {
    border: none;
    padding: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.05em;
}

.teacher-dashboard-wrapper .table tbody tr {
    transition: all 0.2s ease;
}

.teacher-dashboard-wrapper .table tbody tr:hover {
    background: linear-gradient(135deg, #f8fafc 0%, #f3f4f6 100%);
    transform: scale(1.01);
}

/* Alerts */
.teacher-dashboard-wrapper .alert {
    border-radius: 12px;
    border: none;
    padding: 1rem 1.25rem;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.teacher-dashboard-wrapper .alert-success {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
}

.teacher-dashboard-wrapper .alert-info {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #1e40af;
}

.teacher-dashboard-wrapper .alert-warning {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
}

.teacher-dashboard-wrapper .alert-danger {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
}

/* Progress Bars */
.teacher-dashboard-wrapper .progress {
    height: 12px;
    border-radius: 10px;
    background: #e5e7eb;
    overflow: hidden;
}

.teacher-dashboard-wrapper .progress-bar {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    transition: width 0.6s ease;
}

/* Stats Cards */
.teacher-dashboard-wrapper .stats-card {
    border-radius: 16px;
    padding: 1.5rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.teacher-dashboard-wrapper .stats-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}

.teacher-dashboard-wrapper .stats-card .stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1rem;
}

.teacher-dashboard-wrapper .stats-card .stat-icon.primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.teacher-dashboard-wrapper .stats-card .stat-icon.success {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(74, 222, 128, 0.3);
}

.teacher-dashboard-wrapper .stats-card .stat-icon.warning {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
}

.teacher-dashboard-wrapper .stats-card .stat-icon.danger {
    background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(248, 113, 113, 0.3);
}

/* Scrollbar Styling */
.teacher-dashboard-wrapper .sidebar::-webkit-scrollbar {
    width: 6px;
}

.teacher-dashboard-wrapper .sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

.teacher-dashboard-wrapper .sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
}

.teacher-dashboard-wrapper .sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Focus styles for accessibility */
.teacher-dashboard-wrapper .sidebar .nav-link:focus,
.teacher-dashboard-wrapper .topbar .btn:focus,
.teacher-dashboard-wrapper .dropdown-menu .dropdown-item:focus {
    outline: 2px solid #667eea;
    outline-offset: 2px;
}

/* Sidebar collapse/expand animations */
.teacher-dashboard-wrapper .sidebar {
    transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.teacher-dashboard-wrapper .sidebar * {
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

/* Tooltip animation for collapsed sidebar */
@keyframes tooltipSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50%) translateX(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(-50%) translateX(0);
    }
}

.teacher-dashboard-wrapper .sidebar.collapsed .nav-link:hover::after {
    animation: tooltipSlideIn 0.2s ease-out;
}

/* Smooth icon transitions */
.teacher-dashboard-wrapper .sidebar-toggle i,
.teacher-dashboard-wrapper .topbar-sidebar-toggle i {
    transition: transform 0.2s ease;
}

.teacher-dashboard-wrapper .sidebar-toggle:hover i {
    transform: scale(1.1);
}

/* Pulse effect for toggle button */
@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
    }
}

.teacher-dashboard-wrapper .topbar-sidebar-toggle:focus {
    animation: pulse 1.5s infinite;
}

/* Loading Animation */
@keyframes shimmer {
    0% {
        background-position: -1000px 0;
    }
    100% {
        background-position: 1000px 0;
    }
}

.teacher-dashboard-wrapper .skeleton {
    animation: shimmer 2s infinite;
    background: linear-gradient(to right, #f3f4f6 4%, #e5e7eb 25%, #f3f4f6 36%);
    background-size: 1000px 100%;
}
</style>
@endpush

@section('content')
<div class="teacher-dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="bi bi-mortarboard-fill"></i>
                <span class="sidebar-brand-text">LOQ Teacher</span>
            </div>
            <!-- Mobile close button only -->
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle">
                <i class="bi bi-x"></i>
            </button>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-header">Tổng quan</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="{{ route('teacher.dashboard') ?? '#' }}" 
                           class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"
                           data-label="Trang chủ">
                            <i class="bi bi-house-door"></i>
                            <span>Trang chủ</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Thống kê lớp học">
                            <i class="bi bi-graph-up"></i>
                            <span>Thống kê lớp học</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-header">Quản lý đề thi</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="/teacher/exams/create" class="nav-link" data-label="Tạo đề thi">
                            <i class="bi bi-file-earmark-plus"></i>
                            <span>Tạo đề thi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/teacher/exams" class="nav-link" data-label="Đề thi của tôi">
                            <i class="bi bi-list-ul"></i>
                            <span>Đề thi của tôi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('teacher.ai-import.form') }}" 
                           class="nav-link {{ request()->routeIs('teacher.ai-import.*') ? 'active' : '' }}"
                           data-label="Tạo đề từ PDF (AI)">
                            <i class="bi bi-robot text-primary"></i>
                            <span>Tạo đề từ PDF (AI)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Ngân hàng câu hỏi">
                            <i class="bi bi-question-circle"></i>
                            <span>Ngân hàng câu hỏi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('teacher.categories.index') }}" 
                           class="nav-link {{ request()->routeIs('teacher.categories.*') ? 'active' : '' }}"
                           data-label="Danh mục môn học">
                            <i class="bi bi-tags"></i>
                            <span>Danh mục môn học</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-header">Lớp học</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="{{ route('teacher.classes.index') }}" 
                           class="nav-link {{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}"
                           data-label="Lớp học">
                            <i class="bi bi-people"></i>
                            <span>Lớp học</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Kết quả thi">
                            <i class="bi bi-clipboard-data"></i>
                            <span>Kết quả thi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Lịch thi">
                            <i class="bi bi-calendar-event"></i>
                            <span>Lịch thi</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-header">Báo cáo</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Báo cáo lớp học">
                            <i class="bi bi-bar-chart"></i>
                            <span>Báo cáo lớp học</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Xuất báo cáo">
                            <i class="bi bi-download"></i>
                            <span>Xuất báo cáo</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-header">An toàn & Bảo mật</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="{{ route('teacher.violations.flagged') }}" 
                           class="nav-link {{ request()->routeIs('teacher.violations.*') ? 'active' : '' }}"
                           data-label="Vi phạm & Gian lận">
                            <i class="bi bi-shield-exclamation"></i>
                            <span>Vi phạm & Gian lận</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-header">Cài đặt</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Hồ sơ cá nhân">
                            <i class="bi bi-person-gear"></i>
                            <span>Hồ sơ cá nhân</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-label="Cài đặt">
                            <i class="bi bi-gear"></i>
                            <span>Cài đặt</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        
        <!-- User Info in Sidebar -->
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'T', 0, 1)) }}
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name ?? 'Teacher' }}</div>
                    <div class="user-role">{{ Auth::user()->getRoleDisplayName() ?? 'Giáo viên' }}</div>
                </div>
                <div class="user-actions">
                    <div class="dropdown dropup">
                        <button class="btn btn-sm btn-outline-light" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Hồ sơ</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Cài đặt</a></li>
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
                    </div>
                </div>
            </div>
        </div>
    </aside>
    
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>
    
    <!-- Main Content -->
    <main class="main-dashboard">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="topbar-left">
                <!-- Desktop sidebar toggle -->
                <button class="topbar-sidebar-toggle" id="sidebarToggleTopbar" 
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Ẩn/Hiện sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <!-- Mobile sidebar toggle -->
                <button class="sidebar-toggle d-lg-none" id="sidebarToggleTop">
                    <i class="bi bi-list"></i>
                </button>
                <div class="breadcrumb-container">
                    @yield('breadcrumb')
                </div>
            </div>
            <div class="topbar-right">
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <button class="btn btn-outline-primary btn-sm me-2" data-bs-toggle="tooltip" title="Tạo đề thi nhanh">
                        <i class="bi bi-plus"></i>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm me-3" data-bs-toggle="tooltip" title="Tìm kiếm">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                
                <!-- User Menu -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" 
                            type="button" 
                            id="userDropdown"
                            data-bs-toggle="dropdown" 
                            aria-expanded="false">
                        <div class="user-avatar-small me-2">
                            {{ strtoupper(substr(Auth::user()->name ?? 'T', 0, 1)) }}
                        </div>
                        <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Teacher' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><h6 class="dropdown-header">{{ Auth::user()->email ?? 'teacher@example.com' }}</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Hồ sơ cá nhân</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Cài đặt</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-question-circle me-2"></i>Trợ giúp</a></li>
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
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <div class="dashboard-content">
            @yield('teacher-dashboard-content')
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar elements
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggleTop = document.getElementById('sidebarToggleTop');
    const sidebarClose = document.getElementById('sidebarToggle');
    const sidebarToggleTopbar = document.getElementById('sidebarToggleTopbar');
    
    // Load saved sidebar state from localStorage
    const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (sidebarCollapsed && window.innerWidth >= 992) {
        sidebar.classList.add('collapsed');
        updateToggleIcon(true);
    }
    
    // Toggle sidebar collapse (Desktop)
    function toggleSidebarCollapse() {
        const isCollapsed = sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
        updateToggleIcon(isCollapsed);
        
        // Trigger window resize event for charts/tables to adjust
        window.dispatchEvent(new Event('resize'));
    }
    
    // Update toggle button icon
    function updateToggleIcon(isCollapsed) {
        const topbarToggleIcon = sidebarToggleTopbar?.querySelector('i');
        
        if (topbarToggleIcon) {
            topbarToggleIcon.className = isCollapsed ? 'bi bi-layout-sidebar' : 'bi bi-list';
        }
        
        // Update tooltip
        if (sidebarToggleTopbar) {
            const tooltip = bootstrap.Tooltip.getInstance(sidebarToggleTopbar);
            if (tooltip) {
                sidebarToggleTopbar.setAttribute('data-bs-original-title', 
                    isCollapsed ? 'Mở rộng sidebar' : 'Thu gọn sidebar');
            }
        }
    }
    
    // Mobile sidebar toggle
    function toggleSidebarMobile() {
        sidebar.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
    }
    
    function closeSidebarMobile() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    }
    
    // Event listeners
    if (sidebarToggleTopbar) {
        sidebarToggleTopbar.addEventListener('click', function() {
            if (window.innerWidth >= 992) {
                toggleSidebarCollapse();
            } else {
                toggleSidebarMobile();
            }
        });
    }
    
    if (sidebarToggleTop) {
        sidebarToggleTop.addEventListener('click', toggleSidebarMobile);
    }
    
    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeSidebarMobile);
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebarMobile);
    }
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize Dropdown Toggle
    const dropdownButton = document.getElementById('userDropdown');
    if (dropdownButton) {
        console.log('✅ Dropdown button found');
        
        dropdownButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const menu = this.nextElementSibling;
            const isCurrentlyShown = menu.classList.contains('show');
            
            // Close all other dropdowns first
            document.querySelectorAll('.dropdown-menu.show').forEach(m => {
                m.classList.remove('show');
            });
            
            // Toggle this dropdown
            if (!isCurrentlyShown) {
                menu.classList.add('show');
                this.setAttribute('aria-expanded', 'true');
                console.log('✅ Dropdown OPENED');
            } else {
                menu.classList.remove('show');
                this.setAttribute('aria-expanded', 'false');
                console.log('✅ Dropdown CLOSED');
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
                dropdownButton.setAttribute('aria-expanded', 'false');
                console.log('✅ Dropdown closed (clicked outside)');
            }
        });
        
        console.log('✅ Dropdown event listeners attached');
    } else {
        console.error('❌ Dropdown button #userDropdown NOT found!');
    }
    
    // Auto-collapse sidebar on mobile when clicking nav links
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                closeSidebarMobile();
            }
        });
    });
    
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth >= 992) {
                // On desktop, close mobile sidebar and restore collapsed state
                closeSidebarMobile();
            } else {
                // On mobile, remove collapsed class
                sidebar.classList.remove('collapsed');
            }
        }, 250);
    });
    
    // Add keyboard shortcut (Ctrl/Cmd + B) to toggle sidebar
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            if (window.innerWidth >= 992) {
                toggleSidebarCollapse();
            } else {
                toggleSidebarMobile();
            }
        }
    });
});
</script>
@endpush