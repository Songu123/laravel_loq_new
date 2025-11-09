# 📋 Báo cáo Kiểm tra Hệ thống Vi phạm

## ✅ Đã có sẵn (Implemented)

### 1. **Database Migration** ✅
- **File**: `database/migrations/2025_10_22_082454_create_exam_violations_table.php`
- **Bảng**: `exam_violations`
- **Cột**:
  - `id`, `attempt_id`, `user_id`, `exam_id`
  - `violation_type` (9 loại: tab_switch, copy_paste, fullscreen_exit, mouse_leave, right_click, keyboard_shortcut, time_anomaly, multiple_devices, suspicious_pattern)
  - `description`, `metadata` (JSON)
  - `severity` (1=Low, 2=Medium, 3=High, 4=Critical)
  - `ip_address`, `user_agent`
  - `violated_at`, `timestamps`
  - **Indexes**: attempt_id+violation_type, user_id+violated_at, severity

### 2. **Model - ExamViolation** ✅
- **File**: `app/Models/ExamViolation.php`
- **Features**:
  - Relationships: `attempt()`, `user()`, `exam()`
  - Constants cho violation types và severity levels
  - Helper methods:
    - `getSeverityBadgeColor()` - Màu badge theo mức độ
    - `getSeverityText()` - Text hiển thị mức độ
    - `getViolationTypeText()` - Text hiển thị loại vi phạm
  - Scopes:
    - `bySeverity($severity)` - Lọc theo mức độ
    - `byType($type)` - Lọc theo loại
    - `highSeverity()` - Vi phạm mức cao (≥3)
    - `recent($days)` - Vi phạm gần đây

### 3. **Controller - ViolationAnalysisController** ✅ (Một phần)
- **File**: `app/Http/Controllers/ViolationAnalysisController.php`
- **Methods đã implement**:
  - ✅ `logViolation()` - Lưu vi phạm khi học sinh làm bài
  - ✅ `getAttemptViolations()` - Lấy danh sách vi phạm của 1 attempt
  - ✅ `analyzeAttempt()` - Phân tích chi tiết attempt
  - ✅ Helper methods: checkAutoFlag, getTotalViolations, calculateSimilarity, assessRisk

### 4. **Routes** ✅ (Đã đăng ký)
```php
// Teacher routes
Route::get('/violations/flagged', [ViolationAnalysisController::class, 'flaggedAttempts'])
    ->name('violations.flagged');
Route::get('/violations/report/{attempt}', [ViolationAnalysisController::class, 'violationReport'])
    ->name('violations.report');
Route::get('/violations/analysis', [ViolationAnalysisController::class, 'analyzePattern'])
    ->name('violations.analysis');

// Student routes
Route::post('/exams/log-violation', [ViolationAnalysisController::class, 'logViolation'])
    ->name('exams.log-violation');
Route::get('/violations/{attempt}', [ViolationAnalysisController::class, 'getAttemptViolations'])
    ->name('violations.attempt');
```

### 5. **View - Teacher Dashboard** ✅
- **File**: `resources/views/teacher/violations/flagged-attempts.blade.php`
- **Features**:
  - Statistics cards (Tổng vi phạm, Bài thi bị gắn cờ, Mức độ cao, Cần xem xét)
  - Filters (Kỳ thi, Loại vi phạm, Mức độ nghiêm trọng)
  - Table danh sách attempts có vi phạm
  - Actions: Xem báo cáo, Chấp nhận, Hủy kết quả
  - Modals: Approve, Reject
  - Export report button

---

## ❌ Chưa có / Cần bổ sung (Missing)

### 1. **Controller Methods Chưa Implement**
Các methods này đã có routes nhưng chưa có trong controller:

#### a. `flaggedAttempts()` - ❌ CHƯA CÓ
**Mục đích**: Lấy danh sách các bài thi bị gắn cờ (flagged)
**Cần làm**:
```php
public function flaggedAttempts(Request $request)
{
    $query = ExamAttempt::with(['user', 'exam.category', 'violations'])
        ->whereHas('violations', function($q) {
            $q->select(DB::raw('attempt_id'))
              ->groupBy('attempt_id')
              ->havingRaw('COUNT(*) >= 5 OR 
                          SUM(CASE WHEN severity = 4 THEN 1 ELSE 0 END) >= 2 OR
                          SUM(CASE WHEN severity >= 3 THEN 1 ELSE 0 END) >= 3');
        });
    
    // Apply filters
    if ($request->exam_id) {
        $query->where('exam_id', $request->exam_id);
    }
    
    if ($request->violation_type) {
        $query->whereHas('violations', function($q) use ($request) {
            $q->where('violation_type', $request->violation_type);
        });
    }
    
    if ($request->severity) {
        $query->whereHas('violations', function($q) use ($request) {
            $q->where('severity', $request->severity);
        });
    }
    
    $attempts = $query->paginate(20);
    
    // Add violation counts
    $attempts->each(function($attempt) {
        $attempt->high_severity_count = $attempt->violations()
            ->where('severity', '>=', 3)->count();
    });
    
    return view('teacher.violations.flagged-attempts', compact('attempts'));
}
```

#### b. `violationReport()` - ❌ CHƯA CÓ
**Mục đích**: Hiển thị báo cáo chi tiết vi phạm của 1 attempt
**Cần làm**:
```php
public function violationReport($attemptId)
{
    $attempt = ExamAttempt::with([
        'user', 
        'exam', 
        'violations' => function($q) {
            $q->orderBy('violated_at', 'asc');
        },
        'answers.question'
    ])->findOrFail($attemptId);
    
    // Statistics
    $stats = [
        'total_violations' => $attempt->violations->count(),
        'by_type' => $attempt->violations->groupBy('violation_type')
            ->map(function($group) {
                return [
                    'count' => $group->count(),
                    'text' => $group->first()->getViolationTypeText()
                ];
            }),
        'by_severity' => $attempt->violations->groupBy('severity')
            ->map(function($group) {
                return [
                    'count' => $group->count(),
                    'text' => $group->first()->getSeverityText()
                ];
            }),
        'high_severity_count' => $attempt->violations->where('severity', '>=', 3)->count(),
        'timeline' => $attempt->violations->sortBy('violated_at')
    ];
    
    // Risk assessment
    $riskScore = $this->calculateRiskScore($attempt);
    
    return view('teacher.violations.report', compact('attempt', 'stats', 'riskScore'));
}

private function calculateRiskScore($attempt)
{
    $score = 0;
    $violations = $attempt->violations;
    
    // +10 points per violation
    $score += $violations->count() * 10;
    
    // +30 points per critical violation
    $score += $violations->where('severity', 4)->count() * 30;
    
    // +20 points per high severity violation
    $score += $violations->where('severity', 3)->count() * 20;
    
    return min(100, $score);
}
```

#### c. `analyzePattern()` - ❌ CHƯA CÓ
**Mục đích**: Phân tích pattern vi phạm chung
**Cần làm**:
```php
public function analyzePattern(Request $request)
{
    $violations = ExamViolation::with(['user', 'exam'])
        ->when($request->exam_id, function($q) use ($request) {
            $q->where('exam_id', $request->exam_id);
        })
        ->when($request->date_from, function($q) use ($request) {
            $q->where('violated_at', '>=', $request->date_from);
        })
        ->when($request->date_to, function($q) use ($request) {
            $q->where('violated_at', '<=', $request->date_to);
        })
        ->get();
    
    $patterns = [
        'most_common_type' => $violations->groupBy('violation_type')
            ->sortByDesc(function($group) { return $group->count(); })
            ->first(),
        'peak_hours' => $violations->groupBy(function($v) {
            return $v->violated_at->format('H');
        }),
        'repeat_offenders' => $violations->groupBy('user_id')
            ->filter(function($group) { return $group->count() >= 5; })
            ->map(function($group) {
                return [
                    'user' => $group->first()->user,
                    'count' => $group->count()
                ];
            })
    ];
    
    return view('teacher.violations.analysis', compact('patterns', 'violations'));
}
```

### 2. **Views Chưa Có**

#### a. `violation-report.blade.php` - ❌ CHƯA CÓ
**File**: `resources/views/teacher/violations/report.blade.php`
**Cần hiển thị**:
- Thông tin học sinh và bài thi
- Timeline vi phạm (theo thứ tự thời gian)
- Biểu đồ thống kê vi phạm
- Chi tiết từng vi phạm (type, severity, description, metadata)
- Risk score và recommendation
- Actions: Export PDF, Approve/Reject

#### b. `violation-analysis.blade.php` - ❌ CHƯA CÓ
**File**: `resources/views/teacher/violations/analysis.blade.php`
**Cần hiển thị**:
- Biểu đồ xu hướng vi phạm theo thời gian
- Top vi phạm phổ biến
- Repeat offenders
- Peak hours
- Patterns phát hiện được

### 3. **Chức năng Frontend**

#### a. **Log Violation từ Frontend** - ❌ CHƯA TÍCH HỢP
Cần thêm JavaScript vào trang làm bài (`student/exams/take.blade.php`):
```javascript
// Detect tab switch
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        logViolation('tab_switch', 'Học sinh chuyển tab khỏi bài thi', 3);
    }
});

// Detect copy/paste
document.addEventListener('paste', function(e) {
    logViolation('copy_paste', 'Học sinh cố gắng dán nội dung', 4);
    e.preventDefault();
});

// Detect fullscreen exit
document.addEventListener('fullscreenchange', function() {
    if (!document.fullscreenElement) {
        logViolation('fullscreen_exit', 'Học sinh thoát chế độ fullscreen', 3);
    }
});

// Detect mouse leave
document.addEventListener('mouseleave', function() {
    logViolation('mouse_leave', 'Chuột rời khỏi vùng thi', 2);
});

// Detect right click
document.addEventListener('contextmenu', function(e) {
    logViolation('right_click', 'Học sinh click chuột phải', 2);
    e.preventDefault();
});

// Log violation function
function logViolation(type, description, severity) {
    fetch('/student/exams/log-violation', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            attempt_id: window.attemptId,
            exam_id: window.examId,
            violation_type: type,
            description: description,
            severity: severity,
            metadata: {
                timestamp: new Date().toISOString(),
                question_id: window.currentQuestionId
            }
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.total_violations >= 10) {
            alert('Bạn đã vi phạm quá nhiều lần. Bài thi sẽ được tự động nộp.');
            submitExam();
        } else {
            showViolationWarning(data.total_violations);
        }
    });
}
```

#### b. **Menu Navigation** - ❌ CHƯA THÊM VÀO SIDEBAR
Cần thêm vào `teacher-dashboard.blade.php`:
```html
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
```

### 4. **Database**
- ❌ Migration chưa chạy (cần chạy `php artisan migrate`)
- ❌ Chưa có column `is_flagged` trong bảng `exam_attempts`

---

## 📝 Checklist Hoàn thiện

### Cấp độ 1: Cơ bản (Critical)
- [ ] Implement `flaggedAttempts()` method
- [ ] Implement `violationReport()` method
- [ ] Tạo view `report.blade.php`
- [ ] Thêm menu vào sidebar teacher
- [ ] Chạy migration
- [ ] Thêm column `is_flagged` vào `exam_attempts`

### Cấp độ 2: Tích hợp Frontend
- [ ] Thêm violation detection vào exam-take page
- [ ] Hiển thị warning khi có vi phạm
- [ ] Auto-submit sau 10 vi phạm
- [ ] Test logging violations

### Cấp độ 3: Nâng cao
- [ ] Implement `analyzePattern()` method
- [ ] Tạo view `analysis.blade.php`
- [ ] Export PDF report
- [ ] Approve/Reject functionality
- [ ] Email notification cho teacher

---

## 🚀 Hướng dẫn Triển khai Nhanh

### Bước 1: Chạy Migration
```bash
php artisan migrate
```

### Bước 2: Thêm column is_flagged
```bash
php artisan make:migration add_is_flagged_to_exam_attempts_table
```

### Bước 3: Implement missing methods
Cập nhật `ViolationAnalysisController.php` với 3 methods còn thiếu.

### Bước 4: Tạo views
- `resources/views/teacher/violations/report.blade.php`
- `resources/views/teacher/violations/analysis.blade.php`

### Bước 5: Thêm menu vào sidebar
Cập nhật `teacher-dashboard.blade.php`

### Bước 6: Test
- Tạo vài violations thử
- Kiểm tra teacher dashboard
- Xem báo cáo chi tiết

---

## 📊 Tóm tắt

**Hoàn thành**: 60%
- ✅ Database schema
- ✅ Model với relationships
- ✅ Routes đã đăng ký
- ✅ View danh sách đã có
- ✅ API endpoint log violation

**Còn thiếu**: 40%
- ❌ 3 controller methods quan trọng
- ❌ 2 views báo cáo
- ❌ Frontend integration
- ❌ Menu navigation
- ❌ Migration chưa chạy

**Ưu tiên**: Implement các controller methods và views trước, sau đó tích hợp frontend.
