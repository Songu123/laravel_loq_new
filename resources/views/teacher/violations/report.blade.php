@extends('layouts.teacher-dashboard')

@section('title', 'Báo cáo Vi phạm')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('teacher.violations.flagged') }}">Vi phạm</a></li>
        <li class="breadcrumb-item active">Báo cáo chi tiết</li>
    </ol>
</nav>
@endsection

@push('styles')
<style>
.violation-timeline {
    position: relative;
    padding-left: 2rem;
}

.violation-timeline::before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
    padding-left: 1.5rem;
}

.timeline-dot {
    position: absolute;
    left: -0.4rem;
    top: 0.5rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #667eea;
}

.timeline-dot.severity-4 { box-shadow: 0 0 0 2px #dc3545; background: #dc3545; }
.timeline-dot.severity-3 { box-shadow: 0 0 0 2px #ff6b6b; background: #ff6b6b; }
.timeline-dot.severity-2 { box-shadow: 0 0 0 2px #ffc107; background: #ffc107; }
.timeline-dot.severity-1 { box-shadow: 0 0 0 2px #0dcaf0; background: #0dcaf0; }

.risk-meter {
    height: 40px;
    background: #e9ecef;
    border-radius: 20px;
    overflow: hidden;
    position: relative;
}

.risk-meter-fill {
    height: 100%;
    border-radius: 20px;
    transition: width 1s ease-out;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 1rem;
    color: white;
    font-weight: 700;
}

.risk-meter-fill.low { background: linear-gradient(90deg, #10b981 0%, #059669 100%); }
.risk-meter-fill.medium { background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%); }
.risk-meter-fill.high { background: linear-gradient(90deg, #f59e0b 0%, #dc2626 100%); }
.risk-meter-fill.critical { background: linear-gradient(90deg, #dc2626 0%, #991b1b 100%); }

.stat-box {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    height: 100%;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

@media print {
    .no-print { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
}
</style>
@endpush

@section('teacher-dashboard-content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h2 class="mb-1"><i class="bi bi-file-text text-primary me-2"></i>Báo cáo Vi phạm Chi tiết</h2>
            <p class="text-muted mb-0">Phân tích và đánh giá vi phạm của học sinh</p>
        </div>
        <div>
            <button class="btn btn-outline-secondary me-2" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>In báo cáo
            </button>
            <a href="{{ route('teacher.violations.flagged') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <!-- Student & Exam Info -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-person-circle me-2"></i>Thông tin Học sinh</h5>
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-lg me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem;">
                            {{ strtoupper(substr($attempt->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $attempt->user->name }}</h5>
                            <p class="text-muted mb-0">{{ $attempt->user->email }}</p>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted">Mã học sinh</small>
                            <div class="fw-semibold">{{ $attempt->user->student_id ?? 'N/A' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Thời gian thi</small>
                            <div class="fw-semibold">{{ $attempt->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-file-earmark-text me-2"></i>Thông tin Bài thi</h5>
                    <h5 class="mb-2">{{ $attempt->exam->title }}</h5>
                    <p class="text-muted mb-3">{{ $attempt->exam->category->name ?? 'N/A' }}</p>
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted">Điểm số</small>
                            <div class="fw-semibold">
                                <span class="badge bg-{{ $attempt->score >= 70 ? 'success' : ($attempt->score >= 50 ? 'warning' : 'danger') }} fs-6">
                                    {{ $attempt->score }}/{{ $attempt->exam->total_marks ?? 100 }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Thời gian làm bài</small>
                            <div class="fw-semibold">{{ gmdate('H:i:s', $attempt->time_spent ?? 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Risk Assessment -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-shield-exclamation me-2"></i>Đánh giá Mức độ Rủi ro</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center mb-3">
                <div class="col-md-8">
                    <div class="risk-meter">
                        <div class="risk-meter-fill {{ $riskLevel }}" style="width: {{ $riskScore }}%">
                            {{ $riskScore }}%
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <h2 class="mb-0">
                        <span class="badge bg-{{ $riskLevel == 'critical' ? 'danger' : ($riskLevel == 'high' ? 'warning' : ($riskLevel == 'medium' ? 'info' : 'success')) }} px-4 py-3">
                            {{ strtoupper($riskLevel) }}
                        </span>
                    </h2>
                </div>
            </div>
            <div class="alert alert-{{ $riskLevel == 'critical' ? 'danger' : ($riskLevel == 'high' ? 'warning' : 'info') }}">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Khuyến nghị:</strong> {{ $recommendation }}
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-icon" style="background: #e3f2fd; color: #2196f3;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h3 class="mb-1">{{ $stats['total_violations'] }}</h3>
                <small class="text-muted">Tổng vi phạm</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-icon" style="background: #ffebee; color: #f44336;">
                    <i class="bi bi-shield-x"></i>
                </div>
                <h3 class="mb-1">{{ $stats['critical_count'] }}</h3>
                <small class="text-muted">Nghiêm trọng</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-icon" style="background: #fff3e0; color: #ff9800;">
                    <i class="bi bi-shield-fill-exclamation"></i>
                </div>
                <h3 class="mb-1">{{ $stats['high_severity_count'] }}</h3>
                <small class="text-muted">Mức độ cao</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-icon" style="background: #e8f5e9; color: #4caf50;">
                    <i class="bi bi-list-task"></i>
                </div>
                <h3 class="mb-1">{{ $stats['by_type']->count() }}</h3>
                <small class="text-muted">Loại vi phạm</small>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Violation Types -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Phân loại Vi phạm</h5>
                </div>
                <div class="card-body">
                    @foreach($stats['by_type'] as $type => $data)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold">{{ $data['text'] }}</span>
                                <span class="badge bg-primary">{{ $data['count'] }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ ($data['count'] / $stats['total_violations']) * 100 }}%; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Severity Distribution -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Mức độ Nghiêm trọng</h5>
                </div>
                <div class="card-body">
                    @foreach($stats['by_severity']->sortByDesc(function($item, $key) { return $key; }) as $severity => $data)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold">{{ $data['text'] }}</span>
                                <span class="badge bg-{{ $data['color'] }}">{{ $data['count'] }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-{{ $data['color'] }}" role="progressbar" 
                                     style="width: {{ ($data['count'] / $stats['total_violations']) * 100 }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Timeline Vi phạm</h5>
        </div>
        <div class="card-body">
            <div class="violation-timeline">
                @foreach($stats['timeline'] as $violation)
                    <div class="timeline-item">
                        <div class="timeline-dot severity-{{ $violation->severity }}"></div>
                        <div class="card border-start border-{{ $violation->getSeverityBadgeColor() }} border-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">{{ $violation->getViolationTypeText() }}</h6>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $violation->violated_at->format('H:i:s - d/m/Y') }}
                                        </small>
                                    </div>
                                    <span class="badge bg-{{ $violation->getSeverityBadgeColor() }}">
                                        {{ $violation->getSeverityText() }}
                                    </span>
                                </div>
                                <p class="mb-2">{{ $violation->description }}</p>
                                @if($violation->metadata)
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Chi tiết: {{ json_encode($violation->metadata) }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="card mt-4 no-print">
        <div class="card-body">
            <h5 class="card-title mb-3">Hành động</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-success" onclick="approveAttempt()">
                    <i class="bi bi-check-circle me-1"></i>Chấp nhận kết quả
                </button>
                <button class="btn btn-danger" onclick="rejectAttempt()">
                    <i class="bi bi-x-circle me-1"></i>Hủy kết quả
                </button>
                <button class="btn btn-warning" onclick="requestReview()">
                    <i class="bi bi-eye me-1"></i>Yêu cầu xem xét lại
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function approveAttempt() {
    if (confirm('Bạn có chắc muốn chấp nhận kết quả này?')) {
        alert('Chức năng đang được phát triển');
    }
}

function rejectAttempt() {
    if (confirm('Bạn có chắc muốn hủy kết quả này?')) {
        alert('Chức năng đang được phát triển');
    }
}

function requestReview() {
    alert('Yêu cầu xem xét lại đã được gửi');
}
</script>
@endpush
