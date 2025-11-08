@extends('layouts.student-dashboard')

@section('title', 'Dashboard')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
</nav>
@endsection

@section('student-dashboard-content')
<div class="container-fluid">
    <!-- Welcome Section with Quick Actions -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm bg-gradient-primary">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-2">Xin chào, {{ auth()->user()->name }}! 👋</h2>
                            <p class="mb-3" style="opacity: 0.9;">
                                @php
                                    $hour = date('H');
                                    if ($hour < 12) echo "Chào buổi sáng! ";
                                    elseif ($hour < 18) echo "Chào buổi chiều! ";
                                    else echo "Chào buổi tối! ";
                                @endphp
                                Sẵn sàng chinh phục tri thức hôm nay?
                            </p>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('student.exams.index') }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-file-earmark-text me-1"></i> Xem đề thi
                                </a>
                                <a href="{{ route('student.history') }}" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-clock-history me-1"></i> Lịch sử
                                </a>
                                <button class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#practiceModal">
                                    <i class="bi bi-trophy me-1"></i> Luyện tập
                                </button>
                            </div>
                        </div>
                        <div class="text-end d-none d-md-block">
                            <div class="display-4" style="opacity: 0.2;">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Learning Streak - GitHub Style -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <!-- Streak Header -->
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1 fw-bold">
                                <i class="bi bi-fire text-danger me-1"></i>
                                Chuỗi học tập
                            </h6>
                            <small class="text-muted">
                                @if($learningStreak > 0)
                                    {{ $learningStreak }} ngày liên tục 🎯
                                @else
                                    Bắt đầu chuỗi học tập! 💪
                                @endif
                            </small>
                        </div>
                        <div class="text-end">
                            <div class="display-5 fw-bold" style="background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                {{ $learningStreak ?? 0 }}
                            </div>
                            <small class="text-muted">ngày</small>
                        </div>
                    </div>
                    
                    <!-- Contribution Grid (GitHub style) -->
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2 fw-semibold">
                            <i class="bi bi-calendar3 me-1"></i>Hoạt động 12 tuần qua
                        </small>
                        <div class="contribution-grid">
                            @php
                                // Get last 84 days (12 weeks)
                                $contributionDays = [];
                                $attempts = \App\Models\ExamAttempt::where('user_id', auth()->id())
                                    ->whereNotNull('completed_at')
                                    ->where('completed_at', '>=', now()->subDays(84))
                                    ->get()
                                    ->groupBy(function($item) {
                                        return $item->completed_at->format('Y-m-d');
                                    });
                                
                                for ($i = 83; $i >= 0; $i--) {
                                    $date = now()->subDays($i);
                                    $dateStr = $date->format('Y-m-d');
                                    $count = isset($attempts[$dateStr]) ? $attempts[$dateStr]->count() : 0;
                                    
                                    $contributionDays[] = [
                                        'date' => $date,
                                        'count' => $count,
                                        'level' => $count == 0 ? 0 : ($count == 1 ? 1 : ($count <= 2 ? 2 : ($count <= 4 ? 3 : 4)))
                                    ];
                                }
                                
                                // Group by weeks
                                $weeks = array_chunk($contributionDays, 7);
                                
                                // Get months for header
                                $monthsHeader = [];
                                $currentMonth = null;
                                $weekIndex = 0;
                                foreach($weeks as $week) {
                                    $firstDay = $week[0]['date'];
                                    $month = $firstDay->format('M');
                                    if ($month != $currentMonth) {
                                        $monthsHeader[$weekIndex] = $month;
                                        $currentMonth = $month;
                                    }
                                    $weekIndex++;
                                }
                            @endphp
                            
                            <div class="d-flex p-2 bg-white rounded" style="overflow-x: auto;">
                                <!-- Day labels (Mon, Wed, Fri) -->
                                <div class="d-flex flex-column justify-content-around me-2" style="font-size: 10px; color: #6b7280; min-width: 25px;">
                                    <div style="height: 14px; line-height: 14px;">T2</div>
                                    <div style="height: 14px; line-height: 14px; margin-top: 2px;">T4</div>
                                    <div style="height: 14px; line-height: 14px; margin-top: 2px;">T6</div>
                                </div>
                                
                                <div>
                                    <!-- Month labels -->
                                    <div class="d-flex gap-2 mb-1" style="height: 14px;">
                                        @foreach(range(0, count($weeks) - 1) as $i)
                                            <div style="width: 14px; font-size: 10px; color: #6b7280; text-align: center;">
                                                @if(isset($monthsHeader[$i]))
                                                    {{ $monthsHeader[$i] }}
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Grid -->
                                    <div class="d-flex gap-2">
                                        @foreach($weeks as $week)
                                            <div class="d-flex flex-column gap-2">
                                                @foreach($week as $day)
                                                    <div class="contribution-day contribution-level-{{ $day['level'] }}" 
                                                         data-bs-toggle="tooltip" 
                                                         data-bs-placement="top"
                                                         data-bs-html="true"
                                                         title="<strong>{{ $day['date']->format('d/m/Y') }}</strong><br>{{ $day['count'] }} bài thi{{ $day['count'] > 0 ? ' ✓' : '' }}">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Legend -->
                            <div class="d-flex align-items-center justify-content-end gap-2 mt-3">
                                <small class="text-muted fw-semibold">Ít</small>
                                <div class="contribution-day contribution-level-0"></div>
                                <div class="contribution-day contribution-level-1"></div>
                                <div class="contribution-day contribution-level-2"></div>
                                <div class="contribution-day contribution-level-3"></div>
                                <div class="contribution-day contribution-level-4"></div>
                                <small class="text-muted fw-semibold">Nhiều</small>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-3">
                    
                    <!-- Today's Progress -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted fw-semibold">
                                <i class="bi bi-calendar-check me-1"></i>Mục tiêu hôm nay
                            </small>
                            <small class="fw-bold" style="color: {{ ($todayExamsCompleted ?? 0) >= 3 ? '#22c55e' : '#667eea' }};">
                                {{ $todayExamsCompleted ?? 0 }}/3 bài
                            </small>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 style="width: {{ min(100, ($todayExamsCompleted ?? 0) * 33.33) }}%; background: linear-gradient(90deg, #4ade80, #22c55e);">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Đề thi khả dụng</div>
                            <div class="h3 mb-0 font-weight-bold text-gradient">{{ $availableExams ?? 0 }}</div>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> +{{ $newExamsThisWeek ?? 0 }} tuần này
                            </small>
                        </div>
                        <div class="rounded-circle p-3" style="background-color: rgba(13, 110, 253, 0.1);">
                            <i class="bi bi-file-earmark-text text-gradient" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Đã hoàn thành</div>
                            <div class="h3 mb-0 font-weight-bold text-success">{{ $completedExams ?? 0 }}</div>
                            <small class="text-muted">
                                Tổng {{ $totalExams ?? 0 }} đề
                            </small>
                        </div>
                        <div class="rounded-circle p-3" style="background-color: rgba(25, 135, 84, 0.1);">
                            <i class="bi bi-check-circle text-success" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Điểm trung bình</div>
                            <div class="h3 mb-0 font-weight-bold text-warning">{{ number_format($averageScore ?? 0, 1) }}</div>
                            <small class="text-{{ ($averageScore ?? 0) >= 80 ? 'success' : 'muted' }}">
                                <i class="bi bi-{{ ($averageScore ?? 0) >= ($lastMonthAverage ?? 0) ? 'arrow-up' : 'arrow-down' }}"></i>
                                {{ abs(($averageScore ?? 0) - ($lastMonthAverage ?? 0)) > 0 ? number_format(abs(($averageScore ?? 0) - ($lastMonthAverage ?? 0)), 1) : '0' }} so với tháng trước
                            </small>
                        </div>
                        <div class="rounded-circle p-3" style="background-color: rgba(255, 193, 7, 0.1);">
                            <i class="bi bi-bar-chart text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Xếp hạng</div>
                            <div class="h3 mb-0 font-weight-bold text-info">#{{ $ranking ?? '-' }}</div>
                            <small class="text-muted">
                                Top {{ $rankPercentage ?? '0' }}%
                            </small>
                        </div>
                        <div class="rounded-circle p-3" style="background-color: rgba(13, 202, 240, 0.1);">
                            <i class="bi bi-trophy text-info" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Available Exams -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Đề thi mới</h6>
                    <a href="{{ route('student.exams.index') }}" class="btn btn-sm btn-outline-primary">
                        Xem tất cả <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if(isset($recentExams) && $recentExams->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentExams as $exam)
                                <div class="list-group-item px-0 border-0 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $exam->title }}</h6>
                                            <p class="text-muted small mb-2">{{ Str::limit($exam->description, 100) }}</p>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <span class="badge bg-gradient-primary">
                                                    <i class="bi bi-question-circle"></i> {{ $exam->questions_count }} câu
                                                </span>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-star"></i> {{ $exam->total_marks }} điểm
                                                </span>
                                                <span class="badge bg-info">
                                                    <i class="bi bi-clock"></i> {{ $exam->duration_minutes }} phút
                                                </span>
                                                <span class="badge bg-{{ $exam->difficulty_level === 'easy' ? 'success' : ($exam->difficulty_level === 'medium' ? 'warning' : 'danger') }}">
                                                    {{ $exam->difficulty_level_text }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <a href="{{ route('student.exams.show', $exam) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-play-circle"></i> Bắt đầu
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <p class="text-muted mt-3">Chưa có đề thi mới</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity & Quick Stats -->
        <div class="col-lg-4">
            <!-- Recent Results -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Kết quả gần đây</h6>
                </div>
                <div class="card-body">
                    @if(isset($recentResults) && $recentResults->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentResults as $result)
                                <a href="{{ route('student.results.show', $result) }}" 
                                   class="list-group-item list-group-item-action px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-semibold small">{{ Str::limit($result->exam->title, 25) }}</div>
                                            <small class="text-muted">{{ $result->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="badge bg-{{ $result->percentage >= 80 ? 'success' : ($result->percentage >= 50 ? 'warning' : 'danger') }}">
                                                {{ number_format($result->percentage, 1) }}%
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted small mb-0 mt-2">Chưa có kết quả</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Progress Chart -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Tiến độ học tập</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted">Hoàn thành</small>
                            <small class="text-muted">{{ $completedExams ?? 0 }}/{{ $totalExams ?? 0 }}</small>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $totalExams > 0 ? ($completedExams / $totalExams * 100) : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted">Điểm đạt (≥50%)</small>
                            <small class="text-muted">{{ $passedExams ?? 0 }}/{{ $completedExams ?? 0 }}</small>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-gradient-primary" role="progressbar" 
                                 style="width: {{ $completedExams > 0 ? ($passedExams / $completedExams * 100) : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <div class="text-muted small mb-2">Điểm cao nhất</div>
                        <h3 class="text-gradient mb-0">{{ $highestScore ?? 0 }}<small>/100</small></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories & Achievements Section -->
    <div class="row mt-4">
        <!-- Categories -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-folder me-2"></i>Danh mục đề thi</h6>
                </div>
                <div class="card-body">
                    @if(isset($categories) && $categories->count() > 0)
                        <div class="row">
                            @foreach($categories as $category)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <a href="{{ route('student.exams.index', ['category' => $category->id]) }}" 
                                       class="text-decoration-none">
                                        <div class="card h-100 border-0 shadow-sm hover-shadow">
                                            <div class="card-body text-center p-3">
                                                <div class="mb-2 text-primary" style="font-size: 2rem;">
                                                    <i class="bi bi-folder-fill"></i>
                                                </div>
                                                <h6 class="mb-1 small">{{ $category->name }}</h6>
                                                <small class="text-muted">{{ $category->exams_count ?? 0 }} đề</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mb-0 mt-2">Chưa có danh mục nào</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Achievements & Badges -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-trophy me-2"></i>Thành tích</h6>
                </div>
                <div class="card-body">
                    <div class="achievement-item mb-3 p-3 rounded" style="background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);">
                        <div class="d-flex align-items-center">
                            <div class="achievement-icon me-3" style="font-size: 2.5rem;">🏆</div>
                            <div>
                                <h6 class="mb-0">Người mới</h6>
                                <small class="text-dark opacity-75">Hoàn thành 1 bài thi</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="achievement-item mb-3 p-3 rounded bg-light">
                        <div class="d-flex align-items-center">
                            <div class="achievement-icon me-3" style="font-size: 2.5rem; filter: grayscale(1); opacity: 0.5;">🎯</div>
                            <div>
                                <h6 class="mb-0 text-muted">Học giỏi</h6>
                                <small class="text-muted">Đạt điểm 90+ trong 5 bài</small>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar" style="width: {{ min(100, ($highScoreCount ?? 0) * 20) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="achievement-item mb-3 p-3 rounded bg-light">
                        <div class="d-flex align-items-center">
                            <div class="achievement-icon me-3" style="font-size: 2.5rem; filter: grayscale(1); opacity: 0.5;">🔥</div>
                            <div>
                                <h6 class="mb-0 text-muted">Siêng năng</h6>
                                <small class="text-muted">Học liên tục 7 ngày</small>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar bg-warning" style="width: {{ min(100, ($learningStreak ?? 0) * 14.28) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Study Analytics Chart -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Biểu đồ tiến độ học tập</h6>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-light active" data-period="7days">
                            <i class="bi bi-calendar-week me-1"></i>7 ngày
                        </button>
                        <button type="button" class="btn btn-outline-light" data-period="30days">
                            <i class="bi bi-calendar-month me-1"></i>30 ngày
                        </button>
                        <button type="button" class="btn btn-outline-light" data-period="3months">
                            <i class="bi bi-calendar3 me-1"></i>3 tháng
                        </button>
                        <button type="button" class="btn btn-outline-light" data-period="1year">
                            <i class="bi bi-calendar-range me-1"></i>1 năm
                        </button>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container" style="position: relative; height: 350px;">
                        <canvas id="studyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Practice Mode Modal -->
<div class="modal fade" id="practiceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><i class="bi bi-trophy text-warning me-2"></i>Chế độ luyện tập</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Chọn chế độ luyện tập của bạn:</p>
                
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><i class="bi bi-lightning-charge text-warning me-2"></i>Luyện tập nhanh</h6>
                                <small class="text-muted">10 câu hỏi ngẫu nhiên - 10 phút</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                    
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><i class="bi bi-bookmark text-gradient me-2"></i>Ôn tập theo chủ đề</h6>
                                <small class="text-muted">Chọn chủ đề để ôn luyện</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                    
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><i class="bi bi-x-circle text-danger me-2"></i>Ôn câu sai</h6>
                                <small class="text-muted">Luyện lại các câu đã sai</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
}

.list-group-item-action:hover {
    background-color: #f8f9fc;
}

.stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.1) !important;
}

.achievement-item {
    transition: all 0.3s ease;
}

.achievement-item:hover {
    transform: scale(1.02);
}

/* Pulse animation for streak emoji */
@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

/* Gradient text animation */
@keyframes gradient-shift {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

/* GitHub-style Contribution Grid */
.contribution-grid {
    overflow-x: auto;
    padding: 5px;
}

.contribution-day {
    width: 14px;
    height: 14px;
    border-radius: 3px;
    transition: all 0.2s ease;
    cursor: pointer;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.contribution-day:hover {
    transform: scale(1.4);
    outline: 2px solid rgba(102, 126, 234, 0.6);
    z-index: 10;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

/* Contribution levels (More vibrant colors) */
.contribution-level-0 {
    background-color: #f0f0f0;
    border-color: #e0e0e0;
}

.contribution-level-1 {
    background: linear-gradient(135deg, #a8e6cf 0%, #9be9a8 100%);
    border-color: #9be9a8;
}

.contribution-level-2 {
    background: linear-gradient(135deg, #56d68c 0%, #40c463 100%);
    border-color: #40c463;
}

.contribution-level-3 {
    background: linear-gradient(135deg, #3cb371 0%, #30a14e 100%);
    border-color: #30a14e;
}

.contribution-level-4 {
    background: linear-gradient(135deg, #2d8659 0%, #216e39 100%);
    border-color: #216e39;
}
</style>

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Chart variables
let studyChart = null;
let allChartData = null;
let currentPeriod = '7days';

// Parse data from PHP
try {
    allChartData = JSON.parse('{!! json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}');
    console.log('✅ Chart data loaded:', allChartData);
} catch (error) {
    console.error('❌ Error parsing chart data:', error);
    // Fallback data
    allChartData = {
        '7days': {
            labels: ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'],
            examCounts: [0, 0, 0, 0, 0, 0, 0],
            averageScores: [0, 0, 0, 0, 0, 0, 0]
        },
        '30days': {
            labels: [],
            examCounts: [],
            averageScores: []
        },
        '3months': {
            labels: [],
            examCounts: [],
            averageScores: []
        },
        '1year': {
            labels: [],
            examCounts: [],
            averageScores: []
        }
    };
}

// Wait for DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('📊 Initializing chart...');
    
    // Check Chart.js
    if (typeof Chart === 'undefined') {
        console.error('❌ Chart.js not loaded!');
        return;
    }
    
    // Get canvas
    const canvas = document.getElementById('studyChart');
    if (!canvas) {
        console.error('❌ Canvas element not found!');
        return;
    }
    
    console.log('✅ Canvas found, creating chart...');
    
    // Initialize with 7 days data
    if (allChartData && allChartData['7days']) {
        initializeChart(allChartData['7days']);
    }
    
    // Add button event listeners
    const buttons = document.querySelectorAll('.btn-group button[data-period]');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const period = this.getAttribute('data-period');
            changeChartPeriod(period, this);
        });
    });
});

// Initialize chart
function initializeChart(data) {
    console.log('🎨 Creating chart with data:', data);
    
    const ctx = document.getElementById('studyChart');
    if (!ctx) return;
    
    try {
        studyChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Số bài thi',
                        data: data.examCounts,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Điểm trung bình',
                        data: data.averageScores,
                        borderColor: '#4ade80',
                        backgroundColor: 'rgba(74, 222, 128, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#4ade80',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: { size: 13, weight: '600' },
                            padding: 15,
                            usePointStyle: true,
                            color: '#374151'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.9)',
                        padding: 12,
                        borderRadius: 8,
                        titleFont: { size: 14, weight: 'bold' },
                        bodyFont: { size: 13 },
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) label += ': ';
                                if (context.parsed.y !== null) {
                                    if (context.datasetIndex === 0) {
                                        label += context.parsed.y + ' bài';
                                    } else {
                                        label += context.parsed.y.toFixed(1) + '%';
                                    }
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { size: 12 },
                            color: '#6b7280'
                        },
                        title: {
                            display: true,
                            text: '📚 Số bài thi',
                            font: { size: 13, weight: 'bold' },
                            color: '#374151'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            font: { size: 12 },
                            color: '#6b7280',
                            callback: function(value) {
                                return value + '%';
                            }
                        },
                        title: {
                            display: true,
                            text: '🎯 Điểm TB',
                            font: { size: 13, weight: 'bold' },
                            color: '#374151'
                        },
                        grid: {
                            drawOnChartArea: false,
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 12, weight: '600' },
                            color: '#374151'
                        }
                    }
                }
            }
        });
        
        console.log('✅ Chart created successfully!');
    } catch (error) {
        console.error('❌ Error creating chart:', error);
    }
}

// Change chart period
function changeChartPeriod(period, button) {
    console.log('🔄 Switching to period:', period);
    
    currentPeriod = period;
    
    // Update button states
    const buttons = document.querySelectorAll('.btn-group button');
    buttons.forEach(btn => {
        btn.classList.remove('active', 'btn-light');
        btn.classList.add('btn-outline-light');
    });
    button.classList.remove('btn-outline-light');
    button.classList.add('active', 'btn-light');
    
    // Update chart
    if (allChartData && allChartData[period]) {
        updateChart(allChartData[period]);
    } else {
        console.warn('⚠️ No data for period:', period);
    }
}

// Update chart data
function updateChart(data) {
    if (!studyChart) {
        console.warn('⚠️ Chart not initialized');
        return;
    }
    
    console.log('📈 Updating chart with data:', data);
    
    studyChart.data.labels = data.labels;
    studyChart.data.datasets[0].data = data.examCounts;
    studyChart.data.datasets[1].data = data.averageScores;
    studyChart.update('active');
    
    console.log('✅ Chart updated');
}
</script>

<!-- Initialize Bootstrap Tooltips for Contribution Grid -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush
@endsection
