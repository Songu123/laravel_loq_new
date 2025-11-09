# ⚡ Quick Start - Hệ thống Vi phạm

## 🎯 Mục tiêu
Lưu lại các hành vi vi phạm của học sinh khi làm bài thi và giáo viên có thể xem được.

## ✅ Đã Fix xong!

### 1. Controller Methods ✅
- `flaggedAttempts()` - Danh sách bài thi vi phạm
- `violationReport()` - Báo cáo chi tiết từng attempt
- `analyzePattern()` - Phân tích pattern
- `logViolation()` - API lưu vi phạm

### 2. Views ✅
- `flagged-attempts.blade.php` - Danh sách
- `report.blade.php` - Báo cáo chi tiết

### 3. JavaScript ✅
- `anti-cheating.js` - Phát hiện và log vi phạm

### 4. Menu ✅
- Thêm "Vi phạm & Gian lận" vào sidebar teacher

### 5. Routes ✅
```
GET  /teacher/violations/flagged
GET  /teacher/violations/report/{attempt}
GET  /teacher/violations/analysis
POST /student/exams/log-violation
GET  /student/violations/{attempt}
```

---

## 🚀 Sử dụng ngay

### Bước 1: Thêm vào trang thi của học sinh

Mở file: `resources/views/student/exams/take.blade.php`

Thêm vào cuối file (trước `@endsection`):

```blade
@push('scripts')
<script src="{{ asset('js/anti-cheating.js') }}"></script>
<script>
let antiCheating = null;

document.addEventListener('DOMContentLoaded', function() {
    const attemptId = {{ $attempt->id ?? 'null' }};
    const examId = {{ $exam->id }};
    
    if (attemptId) {
        antiCheating = new AntiCheatingMonitor(attemptId, examId, 10);
        antiCheating.start();
    }
});

// Khi nộp bài
function submitExam() {
    if (antiCheating) antiCheating.stop();
    document.getElementById('exam-form').submit();
}
</script>
@endpush
```

### Bước 2: Xem vi phạm (Teacher)

1. Đăng nhập với tài khoản Teacher
2. Vào sidebar → **"An toàn & Bảo mật"** → **"Vi phạm & Gian lận"**
3. Xem danh sách bài thi vi phạm
4. Click icon 📄 để xem báo cáo chi tiết

---

## 🧪 Test ngay

### Test 1: Log violation thủ công

```bash
# Test API endpoint
curl -X POST http://localhost:8000/student/exams/log-violation \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: your-token" \
  -d '{
    "attempt_id": 1,
    "exam_id": 1,
    "violation_type": "tab_switch",
    "description": "Test violation",
    "severity": 3
  }'
```

### Test 2: Tạo vi phạm từ browser

1. Đăng nhập học sinh
2. Vào làm bài thi
3. Mở Console (F12)
4. Chạy:
```javascript
antiCheating.logViolation('test', 'Vi phạm test', 3);
```

### Test 3: Trigger tự động

Khi đang làm bài:
- Chuyển tab → Vi phạm `tab_switch`
- Paste text → Vi phạm `copy_paste`
- Nhấn F12 → Vi phạm `keyboard_shortcut`

---

## 📊 Các loại Vi phạm được phát hiện

1. **tab_switch** - Chuyển tab (Severity: 3 - HIGH)
2. **copy_paste** - Copy/Paste (Severity: 4 - CRITICAL)
3. **fullscreen_exit** - Thoát fullscreen (Severity: 3 - HIGH)
4. **mouse_leave** - Chuột rời màn hình (Severity: 2 - MEDIUM)
5. **right_click** - Click chuột phải (Severity: 1 - LOW)
6. **keyboard_shortcut** - Phím tắt đáng ngờ (Severity: 3 - HIGH)

---

## ⚙️ Cấu hình

### Thay đổi số lần vi phạm tối đa

```javascript
// Mặc định: 10 lần
antiCheating = new AntiCheatingMonitor(attemptId, examId, 10);

// Nghiêm: 5 lần
antiCheating = new AntiCheatingMonitor(attemptId, examId, 5);

// Lỏng: 20 lần
antiCheating = new AntiCheatingMonitor(attemptId, examId, 20);
```

### Auto-flag khi:
- Tổng vi phạm ≥ 5 lần
- Vi phạm CRITICAL ≥ 2 lần
- Vi phạm HIGH ≥ 3 lần

---

## 🔍 Debug

### Kiểm tra database
```sql
-- Xem tất cả vi phạm
SELECT * FROM exam_violations ORDER BY violated_at DESC LIMIT 10;

-- Đếm vi phạm theo loại
SELECT violation_type, COUNT(*) FROM exam_violations GROUP BY violation_type;

-- Vi phạm của 1 attempt
SELECT * FROM exam_violations WHERE attempt_id = 1;
```

### Kiểm tra log
```bash
# Xem log Laravel
tail -f storage/logs/laravel.log

# Hoặc xem trong browser Console
# Mở DevTools (F12) → Console tab
```

---

## 📁 Files đã tạo/sửa

### Created ✅
- `app/Http/Controllers/ViolationAnalysisController.php` - Updated
- `resources/views/teacher/violations/report.blade.php` - NEW
- `public/js/anti-cheating.js` - NEW
- `VIOLATION_USAGE_GUIDE.md` - NEW
- `QUICK_START_VIOLATIONS.md` - NEW (this file)

### Modified ✅
- `resources/views/layouts/teacher-dashboard.blade.php` - Added menu
- `routes/web.php` - Already has routes

---

## 🎉 Hoàn tất!

Hệ thống đã sẵn sàng sử dụng. Bây giờ bạn có thể:

1. ✅ Lưu lại vi phạm của học sinh tự động
2. ✅ Xem danh sách bài thi vi phạm
3. ✅ Xem báo cáo chi tiết từng học sinh
4. ✅ Phân tích pattern vi phạm
5. ✅ Auto-submit khi quá nhiều vi phạm

---

## 📚 Tài liệu

- [VIOLATION_USAGE_GUIDE.md](./VIOLATION_USAGE_GUIDE.md) - Hướng dẫn chi tiết
- [VIOLATION_SYSTEM_STATUS.md](./VIOLATION_SYSTEM_STATUS.md) - Trạng thái hệ thống
- [ANTI_CHEATING_SYSTEM.md](./ANTI_CHEATING_SYSTEM.md) - Tài liệu đầy đủ

---

## ❓ Câu hỏi thường gặp

**Q: Làm sao để tắt một số loại detection?**
A: Comment out trong `anti-cheating.js` method `start()`

**Q: Có thể thay đổi severity không?**
A: Có, sửa trong từng method `monitor*()` trong `anti-cheating.js`

**Q: Vi phạm có xóa được không?**
A: Có, Teacher có thể approve/reject (đang phát triển)

**Q: Học sinh có thể xem vi phạm của mình không?**
A: Có route `/student/violations/{attempt}` để xem

---

**Chúc bạn sử dụng thành công! 🎊**
