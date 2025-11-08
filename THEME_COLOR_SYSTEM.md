# 🎨 Hệ thống màu Unified Theme - Hướng dẫn sử dụng

## 📌 Giới thiệu

Hệ thống quản lý màu tập trung cho cả **Teacher Dashboard** và **Student Dashboard**. Chỉ cần thay đổi màu ở **1 file duy nhất** (`theme-colors.css`) và tất cả sẽ tự động đồng bộ!

---

## 🗂️ Cấu trúc File

```
public/css/
├── theme-colors.css      ← 🎯 FILE CHÍNH - Thay đổi màu tại đây
├── student-theme.css     ← Tự động sử dụng màu từ theme-colors.css
└── teacher-theme.css     ← Tự động sử dụng màu từ theme-colors.css
```

---

## 🚀 Cách sử dụng

### ✅ Thay đổi màu PRIMARY (Màu chính)

Mở file `public/css/theme-colors.css` và tìm đến section **COLOR PALETTE**:

```css
:root {
    /* === PRIMARY COLOR (Purple Gradient) === */
    --theme-primary: #667eea;              /* Thay đổi màu sáng ở đây */
    --theme-primary-dark: #764ba2;         /* Thay đổi màu tối ở đây */
    --theme-primary-rgb: 102, 126, 234;    /* RGB tương ứng (cho shadow) */
}
```

**Ví dụ thay đổi từ Tím → Xanh dương:**

```css
:root {
    --theme-primary: #3b82f6;              /* Blue 500 */
    --theme-primary-dark: #1d4ed8;         /* Blue 700 */
    --theme-primary-rgb: 59, 130, 246;     /* RGB của #3b82f6 */
}
```

**Kết quả:** Tất cả buttons, badges, pagination, navbar, sidebar sẽ chuyển sang màu xanh dương!

---

### ✅ Thay đổi màu SUCCESS (Xanh lá)

```css
:root {
    --theme-success: #4ade80;              /* Thay đổi ở đây */
    --theme-success-dark: #22c55e;         /* Thay đổi ở đây */
    --theme-success-rgb: 74, 222, 128;     /* RGB tương ứng */
}
```

**Ví dụ thay đổi sang Xanh ngọc (Teal):**

```css
:root {
    --theme-success: #14b8a6;
    --theme-success-dark: #0d9488;
    --theme-success-rgb: 20, 184, 166;
}
```

---

### ✅ Thay đổi màu WARNING, DANGER, INFO

Tương tự với các màu khác:

```css
/* WARNING (Vàng/Cam) */
--theme-warning: #fbbf24;
--theme-warning-dark: #f59e0b;

/* DANGER (Đỏ) */
--theme-danger: #f87171;
--theme-danger-dark: #ef4444;

/* INFO (Xanh dương) */
--theme-info: #60a5fa;
--theme-info-dark: #3b82f6;
```

---

## 🎨 Theme Màu có sẵn

File `theme-colors.css` đã chuẩn bị sẵn 7 theme màu phổ biến. Chỉ cần **uncomment** theme bạn thích!

### 1. **Blue Theme** (Xanh dương chuyên nghiệp)
```css
/* Uncomment đoạn này trong theme-colors.css */
:root {
    --theme-primary: #3b82f6;
    --theme-primary-dark: #1d4ed8;
    --theme-primary-rgb: 59, 130, 246;
}
```

### 2. **Green Theme** (Xanh lá sinh động)
```css
:root {
    --theme-primary: #10b981;
    --theme-primary-dark: #059669;
    --theme-primary-rgb: 16, 185, 129;
}
```

### 3. **Orange Theme** (Cam năng động)
```css
:root {
    --theme-primary: #f97316;
    --theme-primary-dark: #ea580c;
    --theme-primary-rgb: 249, 115, 22;
}
```

### 4. **Pink Theme** (Hồng nữ tính)
```css
:root {
    --theme-primary: #ec4899;
    --theme-primary-dark: #db2777;
    --theme-primary-rgb: 236, 72, 153;
}
```

### 5. **Teal Theme** (Xanh ngọc hiện đại)
```css
:root {
    --theme-primary: #14b8a6;
    --theme-primary-dark: #0d9488;
    --theme-primary-rgb: 20, 184, 166;
}
```

### 6. **Indigo Theme** (Chàm sang trọng)
```css
:root {
    --theme-primary: #6366f1;
    --theme-primary-dark: #4f46e5;
    --theme-primary-rgb: 99, 102, 241;
}
```

### 7. **Red Theme** (Đỏ mạnh mẽ)
```css
:root {
    --theme-primary: #ef4444;
    --theme-primary-dark: #dc2626;
    --theme-primary-rgb: 239, 68, 68;
}
```

---

## 📊 Các biến CSS có sẵn

### Màu sắc
- `--theme-primary` / `--theme-primary-dark`
- `--theme-success` / `--theme-success-dark`
- `--theme-info` / `--theme-info-dark`
- `--theme-warning` / `--theme-warning-dark`
- `--theme-danger` / `--theme-danger-dark`
- `--theme-secondary` / `--theme-secondary-dark`

### Gradient presets
- `--gradient-primary`
- `--gradient-success`
- `--gradient-info`
- `--gradient-warning`
- `--gradient-danger`

### Shadow presets
- `--shadow-sm`, `--shadow-md`, `--shadow-lg`, `--shadow-xl`
- `--shadow-primary`, `--shadow-primary-hover`
- `--shadow-success`, `--shadow-info`, `--shadow-warning`, `--shadow-danger`

### Border radius
- `--radius-sm` (6px)
- `--radius-md` (10px)
- `--radius-lg` (12px)
- `--radius-xl` (16px)
- `--radius-full` (9999px)

### Transitions
- `--transition-fast` (0.15s)
- `--transition-base` (0.3s)
- `--transition-slow` (0.5s)

---

## 💡 Ví dụ sử dụng trong code

### Sử dụng gradient
```css
.my-card {
    background: var(--gradient-primary);
}
```

### Sử dụng màu đơn
```css
.my-button {
    background-color: var(--theme-primary);
    color: white;
}

.my-button:hover {
    background-color: var(--theme-primary-dark);
}
```

### Sử dụng shadow
```css
.card {
    box-shadow: var(--shadow-primary);
}

.card:hover {
    box-shadow: var(--shadow-primary-hover);
}
```

### Sử dụng border radius
```css
.rounded-card {
    border-radius: var(--radius-lg);
}
```

### Sử dụng transition
```css
.smooth-element {
    transition: all var(--transition-base);
}
```

---

## 🔧 Cách tính RGB từ HEX

Khi thay đổi màu HEX, cần cập nhật cả giá trị RGB tương ứng (cho shadow có opacity).

**Tool online:** https://www.rapidtables.com/convert/color/hex-to-rgb.html

**Ví dụ:**
- `#667eea` → RGB(102, 126, 234)
- `#3b82f6` → RGB(59, 130, 246)
- `#10b981` → RGB(16, 185, 129)

```css
--theme-primary: #667eea;
--theme-primary-rgb: 102, 126, 234;  /* Phải khớp với HEX */
```

---

## ✅ Checklist thay đổi màu

Khi muốn đổi theme màu mới:

1. ✅ Mở file `public/css/theme-colors.css`
2. ✅ Tìm section `COLOR PALETTE`
3. ✅ Thay đổi giá trị HEX của màu
4. ✅ Cập nhật giá trị RGB tương ứng
5. ✅ Save file
6. ✅ Refresh trình duyệt (Ctrl + F5 để clear cache)
7. ✅ Kiểm tra: buttons, badges, navbar, sidebar, pagination

**KHÔNG CẦN** chỉnh sửa:
- ❌ student-theme.css
- ❌ teacher-theme.css
- ❌ Bất kỳ file .blade.php nào

---

## 🎯 Các thành phần tự động đồng bộ

Khi thay đổi màu trong `theme-colors.css`, các thành phần sau sẽ **TỰ ĐỘNG** cập nhật:

### Student Dashboard:
- ✅ Top Navbar
- ✅ Breadcrumb
- ✅ Buttons (primary, success, info, warning, danger)
- ✅ Badges
- ✅ Progress bars
- ✅ Pagination
- ✅ Cards
- ✅ Modal headers
- ✅ Stats cards
- ✅ Icons

### Teacher Dashboard:
- ✅ Sidebar
- ✅ Top bar
- ✅ Buttons
- ✅ Badges
- ✅ Progress bars
- ✅ Pagination
- ✅ Cards
- ✅ Tables
- ✅ Forms
- ✅ Alerts

---

## 🚨 Lưu ý quan trọng

1. **Thứ tự load CSS:** `theme-colors.css` phải được load TRƯỚC các file khác
2. **Cache:** Nhớ Ctrl + F5 để clear cache sau khi thay đổi
3. **RGB values:** Phải khớp với HEX, nếu không shadow sẽ sai màu
4. **Backup:** Nên backup màu cũ trước khi thay đổi

---

## 📱 Test trên nhiều trình duyệt

Sau khi thay đổi màu, test trên:
- ✅ Chrome/Edge
- ✅ Firefox
- ✅ Safari (nếu có)
- ✅ Mobile browsers

---

## 🔄 Khôi phục màu mặc định

Nếu muốn quay lại màu tím gradient ban đầu:

```css
:root {
    --theme-primary: #667eea;
    --theme-primary-dark: #764ba2;
    --theme-primary-rgb: 102, 126, 234;
}
```

---

## 🎨 Tool hỗ trợ chọn màu

- **Coolors:** https://coolors.co/
- **Adobe Color:** https://color.adobe.com/
- **TailwindCSS Colors:** https://tailwindcss.com/docs/customizing-colors
- **Material Design Colors:** https://materialui.co/colors

---

## 📞 Hỗ trợ

Nếu gặp vấn đề:
1. Kiểm tra file `theme-colors.css` đã được load chưa (F12 → Network)
2. Xem Console có lỗi CSS không
3. Clear cache trình duyệt
4. Kiểm tra giá trị RGB có đúng với HEX không

---

**File:** `public/css/theme-colors.css`  
**Ngày tạo:** 2025-01-08  
**Mục đích:** Quản lý màu tập trung, dễ dàng thay đổi theme toàn bộ hệ thống
