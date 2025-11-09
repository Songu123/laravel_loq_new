# 🔒 Teacher Violation Privacy - Phân Quyền Xem Vi Phạm

## 📋 Tổng Quan

Giáo viên **CHỈ được xem** violations của các bài thi thuộc quyền quản lý của họ:
1. ✅ Đề thi họ tạo ra (`created_by = teacher_id`)
2. ✅ Đề thi trong lớp họ quản lý (`class.teacher_id = teacher_id`)

## 🎯 Mục Đích

- **Bảo mật:** Giáo viên không thấy violations của đề thi người khác tạo
- **Phân quyền rõ ràng:** Mỗi teacher chỉ quản lý phạm vi của mình
- **Tuân thủ privacy:** Không chia sẻ dữ liệu vi phạm giữa các giáo viên

## 🔍 Chi Tiết Implementation

### 1. Flagged Attempts (Danh Sách Vi Phạm)

**Route:** `GET /teacher/violations/flagged-attempts`

**Controller:** `ViolationAnalysisController@flaggedAttempts`

**Logic Filter:**
```php
->whereHas('exam', function($q) use ($teacherId) {
    $q->where(function($subQ) use ($teacherId) {
        // Đề thi giáo viên tạo
        $subQ->where('created_by', $teacherId)
            // HOẶC đề thi trong lớp giáo viên quản lý
            ->orWhereHas('classes', function($classQ) use ($teacherId) {
                $classQ->where('teacher_id', $teacherId);
            });
    });
})
```

**Kết Quả:**
- ✅ Teacher A thấy vi phạm của đề thi A tạo
- ✅ Teacher A thấy vi phạm của đề thi trong Class A quản lý
- ❌ Teacher A KHÔNG thấy vi phạm của đề thi Teacher B tạo
- ❌ Teacher A KHÔNG thấy vi phạm của đề thi trong Class B

### 2. Violation Report (Chi Tiết Vi Phạm)

**Route:** `GET /teacher/violations/report/{attemptId}`

**Controller:** `ViolationAnalysisController@violationReport`

**Logic Filter:**
```php
ExamAttempt::whereHas('exam', function($q) use ($teacherId) {
    $q->where(function($subQ) use ($teacherId) {
        $subQ->where('created_by', $teacherId)
            ->orWhereHas('classes', function($classQ) use ($teacherId) {
                $classQ->where('teacher_id', $teacherId);
            });
    });
})
->findOrFail($attemptId);
```

**Bảo Vệ:**
- Nếu `attemptId` không thuộc quyền → `404 Not Found`
- Teacher không thể xem chi tiết vi phạm của attempt không thuộc quyền

### 3. Get Attempt Violations (API)

**Route:** `GET /student/violations/{attempt}`

**Controller:** `ViolationAnalysisController@getAttemptViolations`

**Authorization:**
```php
$isOwner = $attempt->user_id === $user->id;
$isExamCreator = $attempt->exam->created_by === $user->id;
$isClassTeacher = $attempt->exam->classes()
    ->where('teacher_id', $user->id)
    ->exists();

if (!$isOwner && !$isExamCreator && !$isClassTeacher) {
    abort(403, 'Unauthorized access to this attempt');
}
```

**Cho Phép:**
- ✅ Chính học sinh (owner)
- ✅ Giáo viên tạo đề thi
- ✅ Giáo viên quản lý lớp có đề thi này

### 4. Analyze Pattern (Phân Tích Xu Hướng)

**Route:** `GET /teacher/violations/analysis`

**Controller:** `ViolationAnalysisController@analyzePattern`

**Logic Filter:**
```php
ExamViolation::whereHas('exam', function($q) use ($teacherId) {
    $q->where(function($subQ) use ($teacherId) {
        $subQ->where('created_by', $teacherId)
            ->orWhereHas('classes', function($classQ) use ($teacherId) {
                $classQ->where('teacher_id', $teacherId);
            });
    });
})
```

**Phân Tích:**
- Chỉ violations từ exams thuộc quyền
- Pattern chỉ tính trên phạm vi được phép

## 📊 Database Schema

### Bảng Liên Quan

**1. exams**
```sql
- id
- created_by (FK -> users.id) -- Người tạo đề thi
```

**2. class_rooms**
```sql
- id
- teacher_id (FK -> users.id) -- Giáo viên quản lý lớp
```

**3. class_exam** (Pivot)
```sql
- class_id (FK -> class_rooms.id)
- exam_id (FK -> exams.id)
```

**4. exam_violations**
```sql
- id
- attempt_id (FK -> exam_attempts.id)
- exam_id (FK -> exams.id)
- user_id (FK -> users.id)
```

### Relationships

**Exam Model:**
```php
public function creator() {
    return $this->belongsTo(User::class, 'created_by');
}

public function classes() {
    return $this->belongsToMany(ClassRoom::class, 'class_exam', 'exam_id', 'class_id');
}
```

**ClassRoom Model:**
```php
public function teacher() {
    return $this->belongsTo(User::class, 'teacher_id');
}

public function exams() {
    return $this->belongsToMany(Exam::class, 'class_exam', 'class_id', 'exam_id');
}
```

## 🧪 Test Cases

### Test 1: Teacher Tạo Đề Thi
```
Setup:
- Teacher A tạo Exam 1
- Student S1 thi Exam 1 và có vi phạm

Expected:
✅ Teacher A thấy violations của S1 trong Exam 1
❌ Teacher B KHÔNG thấy violations của S1 trong Exam 1
```

### Test 2: Đề Thi Trong Lớp
```
Setup:
- Teacher A quản lý Class 1
- Exam 2 được gán vào Class 1 (do Teacher B tạo)
- Student S2 thi Exam 2 và có vi phạm

Expected:
✅ Teacher A thấy violations của S2 (vì Exam 2 trong Class 1)
✅ Teacher B thấy violations của S2 (vì B tạo Exam 2)
❌ Teacher C KHÔNG thấy violations của S2
```

### Test 3: Đề Thi Không Thuộc Quyền
```
Setup:
- Teacher A tạo Exam 3
- Teacher B không liên quan gì đến Exam 3
- Teacher B cố truy cập /violations/report/{attempt_của_Exam3}

Expected:
❌ 404 Not Found (không tìm thấy attempt)
```

### Test 4: Học Sinh Xem Vi Phạm Của Chính Mình
```
Setup:
- Student S1 thi Exam 1
- S1 có 5 violations
- S1 cố truy cập API /violations/{attempt_id}

Expected:
✅ S1 thấy được violations của chính mình
```

## 🔐 Security Considerations

### 1. SQL Injection Prevention
- ✅ Sử dụng Eloquent ORM
- ✅ Parameter binding tự động
- ✅ Không có raw SQL queries với user input

### 2. Authorization Bypass
- ✅ Filter ngay tại query level
- ✅ Không thể bypass bằng cách thay đổi URL parameter
- ✅ `findOrFail()` tự động trả về 404 nếu không match filter

### 3. Information Disclosure
- ❌ Không expose attempt IDs của teacher khác
- ❌ Không leak thông tin exam không thuộc quyền
- ✅ Error message generic (404 thay vì 403 để không reveal existence)

## 📝 Code Files Modified

### 1. `app/Http/Controllers/ViolationAnalysisController.php`

**Methods Updated:**
- ✅ `flaggedAttempts()` - Line ~420
- ✅ `violationReport()` - Line ~470
- ✅ `getAttemptViolations()` - Line ~60
- ✅ `analyzePattern()` - Line ~540

**Changes:**
- Added `$teacherId = Auth::id()`
- Added `whereHas('exam', ...)` filter
- Replaced role-based auth with ownership-based auth

## 🎓 Usage Examples

### Teacher Dashboard

**1. Xem Danh Sách Vi Phạm:**
```
URL: /teacher/violations/flagged-attempts
Hiển thị: Chỉ attempts từ exams teacher có quyền
```

**2. Xem Chi Tiết Vi Phạm:**
```
URL: /teacher/violations/report/123
Nếu attempt 123 không thuộc quyền → 404
Nếu thuộc quyền → Hiển thị đầy đủ timeline, stats
```

**3. Filter Theo Đề Thi:**
```
URL: /teacher/violations/flagged-attempts?exam_id=5
Chỉ filter trong các exam teacher có quyền
Nếu exam_id=5 không thuộc quyền → Kết quả rỗng
```

## 🚀 Performance Optimization

### Query Optimization

**Before (N+1 Problem):**
```php
foreach ($attempts as $attempt) {
    if ($attempt->exam->created_by == $teacherId || ...) {
        // Show violation
    }
}
```

**After (Eager Loading + Query Filter):**
```php
ExamAttempt::whereHas('exam', function($q) use ($teacherId) {
    // Filter at database level
})->with(['user', 'exam.category', 'violations'])
->paginate(20);
```

**Benefits:**
- ✅ Single query với JOIN
- ✅ No N+1 queries
- ✅ Database-level filtering (faster)
- ✅ Less memory usage

### Indexing Recommendations

**Thêm Indexes:**
```sql
-- exams table
ALTER TABLE exams ADD INDEX idx_created_by (created_by);

-- class_rooms table  
ALTER TABLE class_rooms ADD INDEX idx_teacher_id (teacher_id);

-- class_exam table
ALTER TABLE class_exam ADD INDEX idx_class_exam (class_id, exam_id);
ALTER TABLE class_exam ADD INDEX idx_exam_class (exam_id, class_id);

-- exam_violations table
ALTER TABLE exam_violations ADD INDEX idx_exam_attempt (exam_id, attempt_id);
```

## ✅ Kết Quả

**Trước khi fix:**
- ❌ Teacher thấy ALL violations trong hệ thống
- ❌ Không có phân quyền
- ❌ Privacy leak

**Sau khi fix:**
- ✅ Teacher chỉ thấy violations thuộc quyền
- ✅ Phân quyền chặt chẽ theo created_by và class ownership
- ✅ Bảo mật thông tin giữa các teacher
- ✅ Performance tối ưu với database-level filtering

## 📅 Changelog

**Date:** 2025-11-10
**Author:** GitHub Copilot
**Changes:**
- Added teacher privacy filter to all violation views
- Updated authorization logic from role-based to ownership-based
- Optimized queries with eager loading and filters
- Added comprehensive documentation

---

**Status:** ✅ Complete
**Version:** 1.0
