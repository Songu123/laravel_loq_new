# 🛡️ Hướng dẫn Sử dụng Hệ thống Vi phạm

## ✅ Đã hoàn thành

### 1. Backend đã sẵn sàng
- ✅ Database table `exam_violations` đã tạo
- ✅ Model `ExamViolation` với đầy đủ relationships
- ✅ Controller `ViolationAnalysisController` với 3 methods:
  - `flaggedAttempts()` - Danh sách bài thi vi phạm
  - `violationReport()` - Báo cáo chi tiết
  - `logViolation()` - API lưu vi phạm
- ✅ Routes đã đăng ký
- ✅ Views đã tạo
- ✅ Menu sidebar đã thêm

### 2. Frontend đã sẵn sàng
- ✅ JavaScript `anti-cheating.js` đã tạo
- ✅ Phát hiện 6 loại vi phạm:
  - Tab switch (chuyển tab)
  - Copy/Paste
  - Fullscreen exit
  - Mouse leave
  - Right click
  - Keyboard shortcuts (F12, Ctrl+Shift+I, etc.)

---

## 📝 Cách sử dụng

### Bước 1: Thêm Anti-Cheating vào trang thi

Mở file trang làm bài thi của học sinh (ví dụ: `student/exams/take.blade.php`) và thêm:

#### 1.1. Thêm script vào head
```blade
@push('scripts')
<script src="{{ asset('js/anti-cheating.js') }}"></script>
@endpush
```

#### 1.2. Khởi tạo monitor khi bắt đầu thi
```blade
@push('scripts')
<script src="{{ asset('js/anti-cheating.js') }}"></script>
<script>
// Khởi tạo anti-cheating monitor
let antiCheating = null;

document.addEventListener('DOMContentLoaded', function() {
    // Lấy attemptId và examId từ page data
    const attemptId = {{ $attempt->id ?? 'null' }};
    const examId = {{ $exam->id }};
    
    if (attemptId) {
        // Khởi tạo monitor với max 10 vi phạm
        antiCheating = new AntiCheatingMonitor(attemptId, examId, 10);
        
        // Bắt đầu monitoring
        antiCheating.start();
        
        console.log('Anti-cheating system activated');
    }
});

// Dừng monitoring khi nộp bài
function submitExam() {
    if (antiCheating) {
        antiCheating.stop();
    }
    
    // Submit form logic...
    document.getElementById('exam-form').submit();
}
</script>
@endpush
```

#### 1.3. Tùy chỉnh số lần vi phạm tối đa
```javascript
// Mặc định: 10 lần
antiCheating = new AntiCheatingMonitor(attemptId, examId, 10);

// Nghiêm ngặt hơn: 5 lần
antiCheating = new AntiCheatingMonitor(attemptId, examId, 5);

// Lỏng hơn: 15 lần
antiCheating = new AntiCheatingMonitor(attemptId, examId, 15);
```

---

### Bước 2: Xem danh sách vi phạm (Teacher)

#### 2.1. Truy cập menu
- Đăng nhập với tài khoản Teacher
- Vào sidebar → **"An toàn & Bảo mật"** → **"Vi phạm & Gian lận"**
- Hoặc truy cập: `http://your-domain/teacher/violations/flagged`

#### 2.2. Sử dụng filters
```
- Lọc theo kỳ thi
- Lọc theo loại vi phạm (tab_switch, copy_paste, etc.)
- Lọc theo mức độ nghiêm trọng (1-4)
```

#### 2.3. Xem báo cáo chi tiết
- Click icon 📄 để xem báo cáo chi tiết của 1 học sinh
- Báo cáo bao gồm:
  - Timeline vi phạm
  - Thống kê theo loại và mức độ
  - Risk score (điểm rủi ro)
  - Khuyến nghị xử lý

---

### Bước 3: Test hệ thống

#### 3.1. Tạo vi phạm thử nghiệm
```javascript
// Trong console browser khi đang làm bài
antiCheating.logViolation(
    'test_violation',  // type
    'Đây là vi phạm test',  // description
    3,  // severity (1-4)
    { test: true }  // metadata
);
```

#### 3.2. Test các hành vi
Khi đang làm bài, thử:
- ✅ Chuyển tab → Sẽ log violation `tab_switch`
- ✅ Paste text → Sẽ log violation `copy_paste`
- ✅ Thoát fullscreen → Sẽ log violation `fullscreen_exit`
- ✅ Click chuột phải → Sẽ log violation `right_click`
- ✅ Nhấn F12 → Sẽ log violation `keyboard_shortcut`

---

## 🔧 Cấu hình nâng cao

### Tùy chỉnh mức độ nghiêm trọng

Trong `anti-cheating.js`, bạn có thể thay đổi severity của từng loại vi phạm:

```javascript
// Ví dụ: Giảm mức độ của right_click từ LOW xuống thấp hơn
monitorRightClick() {
    this.handleRightClick = (e) => {
        e.preventDefault();
        this.logViolation(
            'right_click',
            'Học sinh click chuột phải',
            this.SEVERITY.LOW,  // Thay đổi ở đây: 1=Low, 2=Medium, 3=High, 4=Critical
            {
                timestamp: new Date().toISOString(),
                target: e.target.tagName
            }
        );
        return false;
    };
    
    document.addEventListener('contextmenu', this.handleRightClick);
}
```

### Tắt một số loại detection

Nếu không muốn monitor một loại vi phạm nào đó, comment out trong `start()`:

```javascript
start() {
    if (this.isMonitoring) return;
    
    this.isMonitoring = true;
    console.log('[Anti-Cheating] Monitoring started');
    
    this.monitorTabSwitch();
    this.monitorCopyPaste();
    this.monitorFullscreen();
    // this.monitorMouseLeave();  // Tắt monitor mouse leave
    this.monitorRightClick();
    this.monitorKeyboardShortcuts();
    
    this.showMonitoringBanner();
}
```

---

## 📊 Các loại Vi phạm

| Loại | Code | Mặc định Severity | Mô tả |
|------|------|-------------------|-------|
| Chuyển tab | `tab_switch` | HIGH (3) | Học sinh chuyển tab hoặc minimize window |
| Copy/Paste | `copy_paste` | CRITICAL (4) | Sao chép hoặc dán nội dung |
| Thoát fullscreen | `fullscreen_exit` | HIGH (3) | Thoát chế độ toàn màn hình |
| Chuột rời | `mouse_leave` | MEDIUM (2) | Chuột rời khỏi vùng thi nhiều lần |
| Click phải | `right_click` | LOW (1) | Click chuột phải |
| Phím tắt | `keyboard_shortcut` | HIGH (3) | F12, Ctrl+Shift+I, etc. |
| Thời gian bất thường | `time_anomaly` | MEDIUM (2) | Trả lời quá nhanh/chậm |
| Nhiều thiết bị | `multiple_devices` | CRITICAL (4) | Đăng nhập từ nhiều thiết bị |
| Hành vi đáng ngờ | `suspicious_pattern` | HIGH (3) | Pattern bất thường |

---

## 🎯 Auto-flag Logic

Hệ thống tự động gắn cờ (flag) một bài thi khi:

1. **Tổng vi phạm ≥ 5 lần**, HOẶC
2. **Vi phạm mức CRITICAL ≥ 2 lần**, HOẶC
3. **Vi phạm mức HIGH ≥ 3 lần**

Code trong `checkAutoFlag()`:
```php
$shouldFlag = $violations->count() >= 5 ||
             $violations->where('severity', 4)->count() >= 2 ||
             $violations->where('severity', '>=', 3)->count() >= 3;
```

---

## 🔍 Troubleshooting

### 1. Vi phạm không được lưu

**Kiểm tra:**
```bash
# 1. Migration đã chạy chưa?
php artisan migrate:status | findstr violations

# 2. Route có hoạt động không?
php artisan route:list | findstr violations

# 3. Xem log
tail -f storage/logs/laravel.log
```

**Console errors:**
- Mở DevTools (F12) → Console
- Xem có error gì không khi trigger violation

### 2. Menu không hiện

Kiểm tra file `teacher-dashboard.blade.php` có section:
```blade
<div class="nav-section">
    <div class="nav-section-header">An toàn & Bảo mật</div>
    <ul class="nav-list">
        <li class="nav-item">
            <a href="{{ route('teacher.violations.flagged') }}" ...>
```

### 3. JavaScript không chạy

```html
<!-- Kiểm tra script có load không -->
<script>
console.log('Anti-cheating loaded:', typeof AntiCheatingMonitor !== 'undefined');
</script>
```

---

## 📈 Roadmap

### Phase 2 (Tiếp theo)
- [ ] Export PDF report
- [ ] Email thông báo cho teacher khi có vi phạm
- [ ] Dashboard analytics với charts
- [ ] Approve/Reject functionality hoàn chỉnh
- [ ] Face recognition integration
- [ ] AI-based pattern detection

### Phase 3 (Tương lai)
- [ ] Real-time monitoring dashboard
- [ ] Machine learning suspicious behavior
- [ ] Video recording during exam
- [ ] Multi-device detection nâng cao

---

## 💡 Tips & Best Practices

1. **Thông báo cho học sinh**: Luôn thông báo rõ ràng về hệ thống chống gian lận trước khi thi
2. **Test kỹ**: Tự test tất cả tính năng trước khi áp dụng cho kỳ thi thật
3. **Backup data**: Vi phạm data rất quan trọng, nên backup thường xuyên
4. **Review thủ công**: Không nên tin 100% vào tự động, cần review thủ công các trường hợp nghi ngờ
5. **Điều chỉnh severity**: Tùy theo môn thi và yêu cầu mà điều chỉnh mức độ nghiêm trọng phù hợp

---

## 📞 Support

Nếu cần hỗ trợ, tạo issue hoặc liên hệ:
- Email: support@loq.edu.vn
- Docs: [ANTI_CHEATING_SYSTEM.md](./ANTI_CHEATING_SYSTEM.md)
- Status: [VIOLATION_SYSTEM_STATUS.md](./VIOLATION_SYSTEM_STATUS.md)
