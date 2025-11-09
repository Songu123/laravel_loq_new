# 🔧 Fix Lỗi "Chi tiết vi phạm" trong Class

## ❌ Lỗi Ban Đầu

**Error Message:** `"Unexpected token '<', " "`

**Màn hình:** Teacher xem kết quả thi trong class → Click "Chi tiết vi phạm" → Lỗi JSON parsing

**URL:** `/api/teacher/attempts/{attemptId}/violations`

## 🔍 Nguyên Nhân

### 1. Authorization Check Sai
```php
// Code CŨ - CHỈ check created_by
if ($attempt->exam->created_by !== Auth::id()) {
    abort(403, 'Bạn không có quyền xem vi phạm này.');
}
```

**Vấn đề:**
- ❌ Teacher không tạo exam → `abort(403)` → Trả về HTML error page
- ❌ Browser expect JSON, nhưng nhận HTML → JSON parse error
- ❌ Không check exam trong class của teacher

### 2. Thiếu Logic "Exam in Class"

Exam có thể:
- Do teacher khác tạo
- Nhưng được assign vào class của teacher này
- Teacher có quyền xem vi phạm vì quản lý class

**Ví dụ:**
```
Teacher A quản lý Class 1
Exam X (do Teacher B tạo) được assign vào Class 1
Student S1 (trong Class 1) thi Exam X
→ Teacher A phải thấy violations (vì quản lý lớp)
→ Nhưng code cũ block vì A không phải creator
```

## ✅ Giải Pháp

### Fix `ClassController@getViolations()`

**File:** `app/Http/Controllers/Teacher/ClassController.php`

```php
public function getViolations(ExamAttempt $attempt)
{
    $teacherId = Auth::id();
    
    // Verify teacher has permission to view this attempt
    // Allow if: 1) Teacher created the exam, OR 2) Exam is in teacher's class
    $isExamCreator = $attempt->exam->created_by === $teacherId;
    $isClassTeacher = $attempt->exam->classes()
        ->where('teacher_id', $teacherId)
        ->exists();
    
    if (!$isExamCreator && !$isClassTeacher) {
        // Return JSON error instead of abort()
        return response()->json([
            'error' => 'Unauthorized access',
            'message' => 'Bạn không có quyền xem vi phạm này.'
        ], 403);
    }

    // ... rest of code
}
```

### Những Thay Đổi:

#### 1. Check 2 Điều Kiện
```php
$isExamCreator = $attempt->exam->created_by === $teacherId;
$isClassTeacher = $attempt->exam->classes()
    ->where('teacher_id', $teacherId)
    ->exists();
```

#### 2. Return JSON Thay Vì abort()
```php
// CŨ:
abort(403, 'Bạn không có quyền...');  // → HTML error page

// MỚI:
return response()->json([...], 403);  // → JSON response
```

## 📊 Logic Flow Mới

```
Request: GET /api/teacher/attempts/{attemptId}/violations
           ↓
Check Authorization:
├─ Teacher tạo exam? → ✅ Allow
├─ Exam trong class teacher quản lý? → ✅ Allow  
└─ Không phải cả 2? → ❌ Return JSON error (403)
           ↓
Load violations from database
           ↓
Map to JSON format
           ↓
Return JSON response ✅
```

## 🧪 Test Cases

### Test 1: Teacher Tạo Exam
```
Setup:
- Teacher A tạo Exam 1
- Student S1 thi Exam 1
- Teacher A click "Chi tiết vi phạm"

Expected: ✅ Show violations successfully
```

### Test 2: Exam Trong Class
```
Setup:
- Teacher A quản lý Class 1
- Exam 2 (do Teacher B tạo) trong Class 1
- Student S2 thi Exam 2
- Teacher A click "Chi tiết vi phạm"

Expected: ✅ Show violations successfully (vì A quản lý class)
```

### Test 3: Không Có Quyền
```
Setup:
- Teacher A không tạo Exam 3
- Exam 3 không trong class của A
- Teacher A cố access violations

Expected: ❌ JSON error response (403)
Browser: Show error message (không crash với JSON parse error)
```

## 🔄 Comparison

### Before Fix:

| Scenario | Response | Browser Result |
|----------|----------|----------------|
| Teacher created exam | JSON data | ✅ Works |
| Exam in teacher's class | HTML 403 page | ❌ JSON parse error |
| No permission | HTML 403 page | ❌ JSON parse error |

### After Fix:

| Scenario | Response | Browser Result |
|----------|----------|----------------|
| Teacher created exam | JSON data | ✅ Works |
| Exam in teacher's class | JSON data | ✅ Works |
| No permission | JSON error | ✅ Shows error gracefully |

## 📁 Files Modified

1. ✅ `app/Http/Controllers/Teacher/ClassController.php`
   - Method: `getViolations()`
   - Lines: ~202-230
   - Changes:
     * Added `$isClassTeacher` check
     * Changed `abort(403)` to `response()->json()` 
     * Updated authorization logic

## 🔐 Consistent With Privacy System

Fix này **consistent** với privacy system đã implement ở `ViolationAnalysisController`:

```php
// ViolationAnalysisController - Same pattern
->whereHas('exam', function($q) use ($teacherId) {
    $q->where(function($subQ) use ($teacherId) {
        $subQ->where('created_by', $teacherId)
            ->orWhereHas('classes', function($classQ) use ($teacherId) {
                $classQ->where('teacher_id', $teacherId);
            });
    });
})

// ClassController - Same logic, different syntax
$isExamCreator = $attempt->exam->created_by === $teacherId;
$isClassTeacher = $attempt->exam->classes()
    ->where('teacher_id', $teacherId)->exists();
```

## ✅ Expected Result

**Trước khi fix:**
```
Teacher click "Chi tiết vi phạm"
→ Modal mở
→ Loading spinner
→ Error: "Unexpected token '<'"
→ Modal stuck với loading spinner
```

**Sau khi fix:**
```
Teacher click "Chi tiết vi phạm"
→ Modal mở
→ Loading spinner
→ Load violations thành công ✅
→ Hiển thị timeline violations
→ Show type, severity, time
```

## 🚀 How to Test

1. **Login Teacher A**
2. **Tạo Class 1 với Teacher A là manager**
3. **Assign Exam X (của Teacher B) vào Class 1**
4. **Thêm Student S1 vào Class 1**
5. **Login Student S1 → Thi Exam X với vi phạm**
6. **Login lại Teacher A**
7. **Vào: Classes → Class 1 → Exams → Exam X → Results**
8. **Click "Chi tiết vi phạm" ở bài thi của S1**
9. **Expected:** Modal hiển thị violations thành công

## 📝 Additional Notes

### JSON Response Format

```json
{
  "violations": [
    {
      "id": 1,
      "violation_type": "tab_switch",
      "description": "Chuyển tab",
      "violated_at": "2025-11-10T02:28:15+07:00",
      "severity": 2,
      "severity_text": "Trung bình"
    }
  ],
  "total_count": 1,
  "attempt_id": 123
}
```

### Error Response Format

```json
{
  "error": "Unauthorized access",
  "message": "Bạn không có quyền xem vi phạm này."
}
```

---

**Date:** 2025-11-10  
**Status:** ✅ Fixed  
**Impact:** High (Blocking teacher from viewing violations in class exams)
