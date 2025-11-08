# ✨ Tính năng Toggle Sidebar - Ẩn/Hiện Sidebar

## 📋 Tổng quan

Đã thêm chức năng toggle sidebar (ẩn/hiện) cho Teacher Dashboard để tối ưu hóa không gian làm việc và cải thiện trải nghiệm người dùng.

## 🎯 Tính năng chính

### 1. **Desktop Mode (≥ 992px)**
- ✅ Thu gọn sidebar thành thanh icon nhỏ (70px)
- ✅ Mở rộng sidebar về kích thước đầy đủ (280px)
- ✅ Lưu trạng thái sidebar vào localStorage
- ✅ Hiển thị tooltip khi hover vào icon (sidebar collapsed)
- ✅ Tự động điều chỉnh content area

### 2. **Mobile Mode (< 992px)**
- ✅ Sidebar overlay từ trái sang
- ✅ Backdrop tối khi mở sidebar
- ✅ Tự động đóng khi click vào link
- ✅ Tự động đóng khi click ra ngoài

### 3. **Keyboard Shortcuts**
- ⌨️ **Ctrl/Cmd + B**: Toggle sidebar (Desktop & Mobile)

## 🎨 UI/UX Improvements

### Desktop (Sidebar Collapsed)
```
┌──────┐ ┌────────────────────────────────┐
│  🏠  │ │                                │
│  📊  │ │    Content Area (Rộng hơn)    │
│  📝  │ │                                │
│  👥  │ │                                │
└──────┘ └────────────────────────────────┘
   70px           Auto-expanded
```

### Desktop (Sidebar Expanded)
```
┌─────────────────┐ ┌────────────────────┐
│ 🏠 Trang chủ    │ │                    │
│ 📊 Thống kê     │ │   Content Area     │
│ 📝 Đề thi       │ │                    │
│ 👥 Lớp học      │ │                    │
└─────────────────┘ └────────────────────┘
      280px              Auto
```

## 🔧 Cách sử dụng

### Cho người dùng:

1. **Mở/Đóng sidebar trên Desktop:**
   - Click vào icon `☰` ở góc trên bên trái topbar
   - Hoặc click vào icon `«` trong sidebar
   - Hoặc nhấn **Ctrl + B** (Cmd + B trên Mac)

2. **Mở/Đóng sidebar trên Mobile:**
   - Click vào icon `☰` ở góc trên bên trái
   - Click vào nền tối để đóng
   - Hoặc nhấn **Ctrl + B**

3. **Xem tên menu khi sidebar collapsed:**
   - Di chuột vào icon menu → tooltip hiện tên đầy đủ

### Cho Developer:

#### HTML Structure:
```html
<!-- Topbar Toggle Button (Desktop) -->
<button class="topbar-sidebar-toggle" id="sidebarToggleTopbar">
    <i class="bi bi-list"></i>
</button>

<!-- Sidebar Toggle Button (In Sidebar) -->
<button class="sidebar-toggle sidebar-toggle-desktop" id="sidebarToggleDesktop">
    <i class="bi bi-chevron-left"></i>
</button>

<!-- Nav Link với data-label cho tooltip -->
<a href="#" class="nav-link" data-label="Tên menu">
    <i class="bi bi-icon"></i>
    <span>Tên menu</span>
</a>
```

#### JavaScript API:
```javascript
// Toggle programmatically
const sidebar = document.getElementById('sidebar');
sidebar.classList.toggle('collapsed');

// Check state
const isCollapsed = sidebar.classList.contains('collapsed');

// Get saved state
const savedState = localStorage.getItem('sidebarCollapsed');
```

#### CSS Classes:
```css
.sidebar              /* Normal sidebar */
.sidebar.collapsed    /* Collapsed sidebar */
.sidebar.show         /* Mobile sidebar visible */
```

## 📱 Responsive Behavior

| Screen Size | Behavior |
|------------|----------|
| **≥ 992px** | Sidebar can be collapsed/expanded. State persists. |
| **< 992px** | Sidebar is overlay. Always expanded when shown. |

## 🎨 CSS Variables

```css
:root {
    --sidebar-width: 280px;
    --sidebar-collapsed-width: 70px;
    --topbar-height: 70px;
    --sidebar-bg: #1e293b;
    --sidebar-accent: #4f46e5;
}
```

## 🔄 State Management

### LocalStorage Keys:
- `sidebarCollapsed`: `"true"` hoặc `"false"`

### State Flow:
```
Page Load → Check localStorage → Apply saved state
User Toggle → Update UI → Save to localStorage
Window Resize → Adjust responsive behavior
```

## ⚡ Performance

- ✅ CSS transitions với `cubic-bezier` mượt mà
- ✅ Hardware acceleration với `transform`
- ✅ Debounced resize handler (250ms)
- ✅ Minimal DOM reflows

## 🎯 Animation Timing

| Element | Transition | Duration |
|---------|-----------|----------|
| Sidebar width | `cubic-bezier(0.4, 0, 0.2, 1)` | 300ms |
| Content margin | `cubic-bezier(0.4, 0, 0.2, 1)` | 300ms |
| Text fade | `ease` | 300ms |
| Icon rotation | `ease` | 200ms |

## 🔐 Accessibility

- ✅ Keyboard navigation support
- ✅ Focus visible indicators
- ✅ ARIA labels (có thể cải thiện thêm)
- ✅ Tooltips cho collapsed state
- ✅ Reduced motion support (có thể thêm)

## 🐛 Known Issues & Future Improvements

### To-Do:
- [ ] Thêm animation cho tooltip
- [ ] Thêm `prefers-reduced-motion` support
- [ ] Thêm ARIA attributes đầy đủ hơn
- [ ] Thêm sidebar resize handle (drag to resize)
- [ ] Sync state across tabs (BroadcastChannel API)

## 📁 Files Modified

```
public/css/dashboard.css                    (Updated)
resources/views/layouts/teacher-dashboard.blade.php  (Updated)
```

## 🎓 Cách áp dụng cho Student Dashboard

Copy tương tự cho student layout:

1. Copy CSS từ `dashboard.css`
2. Copy HTML structure từ teacher layout
3. Copy JavaScript logic
4. Adjust colors/styling nếu cần

## 📞 Support

Nếu có vấn đề, kiểm tra:
1. Browser console có lỗi không?
2. LocalStorage có hoạt động không?
3. Bootstrap JS đã load đúng chưa?
4. CSS file đã được cache chưa? (Ctrl+F5 để clear)

---

**Version:** 1.0.0  
**Last Updated:** November 3, 2025  
**Author:** LOQ Development Team
