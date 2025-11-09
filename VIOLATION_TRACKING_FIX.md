# 🔧 Fix Lỗi Violation Không Lưu Vào Database

## ❌ Vấn Đề Ban Đầu

Khi học sinh vi phạm trong khi làm bài thi, hệ thống không lưu violations vào database (luôn có 0 violations).

## 🔍 Nguyên Nhân

1. **Không có `attempt_id` khi bắt đầu thi**
   - Controller `take()` không tạo `ExamAttempt` khi học sinh bắt đầu làm bài
   - View cần `$attempt->id` để log violations nhưng biến này không tồn tại
   - JavaScript đang set `attemptId = null`

2. **Attempt chỉ được tạo khi nộp bài**
   - Method `submit()` mới tạo `ExamAttempt`
   - Nếu học sinh chưa nộp bài thì không có attempt để log violations

## ✅ Giải Pháp

### 1. Tạo ExamAttempt Ngay Khi Bắt Đầu Thi

**File:** `app/Http/Controllers/Student/StudentController.php`

```php
public function take(Exam $exam)
{
    // ... existing checks ...
    
    // Create attempt when starting the exam (for violation tracking)
    $attempt = ExamAttempt::create([
        'exam_id' => $exam->id,
        'user_id' => auth()->id(),
        'total_questions' => $questions->count(),
        'started_at' => now(),
        'completed_at' => null, // Will be set when submitting
        'time_spent' => 0, // Will be calculated when submitting
    ]);

    return view('student.exams.take', compact('exam', 'questions', 'attempt'));
}
```

### 2. Cập Nhật Submit() Để Sử Dụng Attempt Đã Có

**File:** `app/Http/Controllers/Student/StudentController.php`

```php
public function submit(Request $request, Exam $exam)
{
    DB::beginTransaction();
    
    try {
        // Get all questions first
        $questions = $exam->questions()->with('answers')->get();
        
        // Get the existing attempt (created when starting the exam)
        $attempt = ExamAttempt::where('id', $request->attempt_id)
            ->where('user_id', auth()->id())
            ->where('exam_id', $exam->id)
            ->firstOrFail();
        
        // Update attempt completion details
        $attempt->update([
            'completed_at' => now(),
            'time_spent' => $request->time_spent ?? 0,
        ]);
        
        // ... rest of the code ...
    }
}
```

### 3. Thêm attempt_id Vào Form

**File:** `resources/views/student/exams/take.blade.php`

```html
<form id="examForm" action="{{ route('student.exams.submit', $exam) }}" method="POST">
    @csrf
    <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">
    <input type="hidden" name="time_spent" id="timeSpent" value="0">
    ...
</form>
```

## 📊 Luồng Hoạt Động Mới

### Trước Fix:
```
Bắt đầu thi → KHÔNG có attempt
              ↓
           Vi phạm → attemptId = null → KHÔNG lưu được
              ↓
           Nộp bài → Tạo attempt lần đầu
```

### Sau Fix:
```
Bắt đầu thi → Tạo attempt ngay (với completed_at = null)
              ↓
           Vi phạm → attemptId = <valid_id> → Lưu thành công ✅
              ↓
           Nộp bài → Cập nhật attempt đã có (set completed_at, time_spent)
```

## 🎯 Anti-Cheating System (Đã Có Sẵn)

Hệ thống chống gian lận đã được tích hợp hoàn chỉnh trong `take.blade.php`:

### Các Loại Vi Phạm Được Phát Hiện:

1. **Tab/Window Switch** (Severity: 2)
   - Chuyển tab/cửa sổ
   - Mất focus

2. **Copy/Paste/Cut** (Severity: 2)
   - Sao chép nội dung
   - Dán nội dung
   - Cắt nội dung

3. **Right Click** (Severity: 1)
   - Click chuột phải

4. **Keyboard Shortcuts** (Severity: 2-3)
   - Ctrl+C, Ctrl+V, Ctrl+X, Ctrl+A
   - F12, Ctrl+Shift+I/J/C (Developer Tools)
   - Ctrl+U (View Source)
   - PrintScreen

5. **Fullscreen Exit** (Severity: 3)
   - Thoát chế độ toàn màn hình

6. **Mouse Leave** (Severity: 1)
   - Chuột rời khỏi cửa sổ quá 3 giây

7. **Multiple Windows/Tabs** (Severity: 4)
   - Mở nhiều tab/cửa sổ cùng lúc

8. **Time Anomaly** (Severity: 2)
   - Không có hoạt động quá 2 phút

### Cơ Chế Hoạt Động:

- **Max Violations:** 10 lần
- **Auto-Submit:** Tự động nộp bài khi đạt 10 vi phạm
- **Toast Notifications:** Cảnh báo ngay lập tức cho học sinh
- **API Logging:** Gửi violations đến backend qua route `student.exams.log-violation`

## 🧪 Kiểm Tra Fix

### 1. Test Cơ Bản
```bash
# Kiểm tra số violations trước khi test
php artisan tinker
>>> \App\Models\ExamViolation::count()

# Làm bài thi và thực hiện các hành động:
# - Chuyển tab (Ctrl+Tab)
# - Copy text (Ctrl+C)
# - Click chuột phải
# - Nhấn F12

# Kiểm tra lại database
>>> \App\Models\ExamViolation::count()
>>> \App\Models\ExamViolation::latest()->first()
```

### 2. Xem Chi Tiết Violations
```bash
php artisan tinker
>>> $violations = \App\Models\ExamViolation::with('attempt', 'student', 'exam')->get()
>>> foreach($violations as $v) { 
...     echo "{$v->violation_type} - {$v->description} - Severity: {$v->severity}\n"; 
... }
```

### 3. Xem Qua Teacher Dashboard
- Đăng nhập teacher
- Vào menu "An toàn & Bảo mật"
- Click "Vi phạm & Gian lận"
- Xem danh sách bài thi có vi phạm

## 📁 Files Đã Thay Đổi

1. ✅ `app/Http/Controllers/Student/StudentController.php`
   - Method `take()`: Tạo attempt khi bắt đầu
   - Method `submit()`: Sử dụng attempt đã có

2. ✅ `resources/views/student/exams/take.blade.php`
   - Thêm hidden input `attempt_id`
   - JavaScript anti-cheating đã có sẵn

## ⚠️ Lưu Ý

1. **Attempt Chưa Hoàn Thành**
   - Các attempt có `completed_at = null` là những bài thi chưa nộp
   - Cần thêm cleanup job để xóa những attempt cũ chưa hoàn thành

2. **CSRF Token**
   - Đã được setup trong layout `student-dashboard.blade.php`
   - JavaScript tự động lấy từ meta tag

3. **Route Đúng**
   - Route: `POST /student/exams/log-violation`
   - Name: `student.exams.log-violation`
   - Controller: `ViolationAnalysisController@logViolation`

## 🚀 Kết Quả Mong Đợi

Sau khi fix:
- ✅ Violations được lưu vào database khi học sinh vi phạm
- ✅ Teacher có thể xem danh sách vi phạm
- ✅ Hệ thống tự động nộp bài sau 10 vi phạm
- ✅ Học sinh nhận cảnh báo mỗi khi vi phạm

## 📝 Test Cases

### Test 1: Tab Switch
```
1. Bắt đầu làm bài thi
2. Chuyển sang tab khác (Ctrl+Tab)
3. Chuyển lại tab bài thi
Expected: Toast cảnh báo xuất hiện, violation được lưu
```

### Test 2: Copy/Paste
```
1. Bắt đầu làm bài thi
2. Bôi đen text câu hỏi
3. Nhấn Ctrl+C
Expected: Popup cảnh báo, không copy được, violation được lưu
```

### Test 3: Developer Tools
```
1. Bắt đầu làm bài thi
2. Nhấn F12
Expected: Không mở được DevTools, violation severity 3 được lưu
```

### Test 4: Max Violations
```
1. Bắt đầu làm bài thi
2. Thực hiện 10 hành động vi phạm
Expected: Bài thi tự động nộp, hiển thị alert
```

## 🎓 Cách Sử Dụng (Giáo Viên)

1. **Xem Vi Phạm Của Một Bài Thi:**
   - Dashboard → "An toàn & Bảo mật" → "Vi phạm & Gian lận"
   - Chọn bài thi trong danh sách

2. **Xem Chi Tiết Vi Phạm:**
   - Click "Xem chi tiết" trên một attempt
   - Xem timeline vi phạm
   - Xem risk meter
   - Xem thống kê theo loại

3. **Lọc Bài Thi:**
   - Theo độ nghiêm trọng (Thấp, Trung bình, Cao, Rất cao)
   - Theo khoảng thời gian
   - Theo số lượng vi phạm

---

**Tạo:** <?= date('Y-m-d H:i:s') ?>
**Trạng thái:** ✅ Đã fix xong
