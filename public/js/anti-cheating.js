/**
 * Anti-Cheating Detection System
 * Phát hiện và log các hành vi vi phạm trong khi thi
 */

class AntiCheatingMonitor {
    constructor(attemptId, examId, maxViolations = 10) {
        this.attemptId = attemptId;
        this.examId = examId;
        this.maxViolations = maxViolations;
        this.violationCount = 0;
        this.isMonitoring = false;
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        
        // Violation severity levels
        this.SEVERITY = {
            LOW: 1,
            MEDIUM: 2,
            HIGH: 3,
            CRITICAL: 4
        };
        
        // Debounce timers
        this.mouseLeaveTimer = null;
        this.mouseLeaveCount = 0;
    }

    /**
     * Start monitoring
     */
    start() {
        if (this.isMonitoring) return;
        
        this.isMonitoring = true;
        console.log('[Anti-Cheating] Monitoring started');
        
        // Attach event listeners
        this.monitorTabSwitch();
        this.monitorCopyPaste();
        this.monitorFullscreen();
        this.monitorMouseLeave();
        this.monitorRightClick();
        this.monitorKeyboardShortcuts();
        
        // Show warning banner
        this.showMonitoringBanner();
    }

    /**
     * Stop monitoring
     */
    stop() {
        this.isMonitoring = false;
        console.log('[Anti-Cheating] Monitoring stopped');
        
        // Remove event listeners
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        document.removeEventListener('paste', this.handlePaste);
        document.removeEventListener('fullscreenchange', this.handleFullscreenChange);
        document.removeEventListener('mouseleave', this.handleMouseLeave);
        document.removeEventListener('contextmenu', this.handleRightClick);
        document.removeEventListener('keydown', this.handleKeyDown);
    }

    /**
     * Monitor tab switching
     */
    monitorTabSwitch() {
        this.handleVisibilityChange = () => {
            if (document.hidden) {
                this.logViolation(
                    'tab_switch',
                    'Học sinh chuyển tab hoặc rời khỏi cửa sổ thi',
                    this.SEVERITY.HIGH,
                    {
                        timestamp: new Date().toISOString(),
                        hidden: document.hidden
                    }
                );
            }
        };
        
        document.addEventListener('visibilitychange', this.handleVisibilityChange);
    }

    /**
     * Monitor copy/paste
     */
    monitorCopyPaste() {
        this.handlePaste = (e) => {
            e.preventDefault();
            this.logViolation(
                'copy_paste',
                'Học sinh cố gắng dán nội dung vào bài thi',
                this.SEVERITY.CRITICAL,
                {
                    timestamp: new Date().toISOString(),
                    clipboardData: 'blocked'
                }
            );
        };
        
        this.handleCopy = (e) => {
            e.preventDefault();
            this.logViolation(
                'copy_paste',
                'Học sinh cố gắng sao chép nội dung',
                this.SEVERITY.MEDIUM,
                {
                    timestamp: new Date().toISOString(),
                    action: 'copy'
                }
            );
        };
        
        document.addEventListener('paste', this.handlePaste);
        document.addEventListener('copy', this.handleCopy);
    }

    /**
     * Monitor fullscreen exit
     */
    monitorFullscreen() {
        this.handleFullscreenChange = () => {
            if (!document.fullscreenElement) {
                this.logViolation(
                    'fullscreen_exit',
                    'Học sinh thoát chế độ toàn màn hình',
                    this.SEVERITY.HIGH,
                    {
                        timestamp: new Date().toISOString()
                    }
                );
            }
        };
        
        document.addEventListener('fullscreenchange', this.handleFullscreenChange);
    }

    /**
     * Monitor mouse leaving exam area
     */
    monitorMouseLeave() {
        this.handleMouseLeave = () => {
            this.mouseLeaveCount++;
            
            // Chỉ log nếu rời chuột nhiều lần (tránh false positive)
            if (this.mouseLeaveCount >= 3) {
                this.logViolation(
                    'mouse_leave',
                    'Chuột rời khỏi vùng làm bài nhiều lần',
                    this.SEVERITY.MEDIUM,
                    {
                        timestamp: new Date().toISOString(),
                        count: this.mouseLeaveCount
                    }
                );
                this.mouseLeaveCount = 0; // Reset
            }
        };
        
        document.addEventListener('mouseleave', this.handleMouseLeave);
    }

    /**
     * Monitor right click
     */
    monitorRightClick() {
        this.handleRightClick = (e) => {
            e.preventDefault();
            this.logViolation(
                'right_click',
                'Học sinh click chuột phải',
                this.SEVERITY.LOW,
                {
                    timestamp: new Date().toISOString(),
                    target: e.target.tagName
                }
            );
            return false;
        };
        
        document.addEventListener('contextmenu', this.handleRightClick);
    }

    /**
     * Monitor suspicious keyboard shortcuts
     */
    monitorKeyboardShortcuts() {
        const suspiciousKeys = [
            { key: 'F12', severity: this.SEVERITY.HIGH },
            { key: 'F11', severity: this.SEVERITY.LOW },
            { ctrl: true, shift: true, key: 'I', severity: this.SEVERITY.HIGH },
            { ctrl: true, shift: true, key: 'J', severity: this.SEVERITY.HIGH },
            { ctrl: true, shift: true, key: 'C', severity: this.SEVERITY.HIGH },
            { ctrl: true, key: 'U', severity: this.SEVERITY.HIGH },
        ];
        
        this.handleKeyDown = (e) => {
            const pressed = {
                key: e.key,
                ctrl: e.ctrlKey,
                shift: e.shiftKey,
                alt: e.altKey
            };
            
            for (const suspicious of suspiciousKeys) {
                if (this.matchKeyCombo(pressed, suspicious)) {
                    e.preventDefault();
                    this.logViolation(
                        'keyboard_shortcut',
                        `Phím tắt đáng ngờ: ${this.getKeyComboString(suspicious)}`,
                        suspicious.severity,
                        {
                            timestamp: new Date().toISOString(),
                            combo: this.getKeyComboString(suspicious)
                        }
                    );
                    return false;
                }
            }
        };
        
        document.addEventListener('keydown', this.handleKeyDown);
    }

    /**
     * Check if key combination matches
     */
    matchKeyCombo(pressed, target) {
        if (target.key && pressed.key !== target.key) return false;
        if (target.ctrl && !pressed.ctrl) return false;
        if (target.shift && !pressed.shift) return false;
        if (target.alt && !pressed.alt) return false;
        return true;
    }

    /**
     * Get key combination string
     */
    getKeyComboString(combo) {
        const parts = [];
        if (combo.ctrl) parts.push('Ctrl');
        if (combo.shift) parts.push('Shift');
        if (combo.alt) parts.push('Alt');
        if (combo.key) parts.push(combo.key);
        return parts.join('+');
    }

    /**
     * Log violation to server
     */
    async logViolation(type, description, severity, metadata = {}) {
        if (!this.isMonitoring) return;
        
        try {
            const response = await fetch('/student/exams/log-violation', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    attempt_id: this.attemptId,
                    exam_id: this.examId,
                    violation_type: type,
                    description: description,
                    severity: severity,
                    metadata: metadata
                })
            });
            
            if (!response.ok) {
                throw new Error('Failed to log violation');
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.violationCount = data.total_violations;
                console.log(`[Anti-Cheating] Violation logged: ${type} (Total: ${this.violationCount})`);
                
                // Show warning
                this.showViolationWarning(type, severity);
                
                // Check if max violations reached
                if (this.violationCount >= this.maxViolations) {
                    this.handleMaxViolations();
                }
            }
        } catch (error) {
            console.error('[Anti-Cheating] Error logging violation:', error);
        }
    }

    /**
     * Show violation warning to student
     */
    showViolationWarning(type, severity) {
        const warningDiv = document.createElement('div');
        warningDiv.className = `alert alert-${severity >= this.SEVERITY.HIGH ? 'danger' : 'warning'} alert-dismissible fade show`;
        warningDiv.style.cssText = 'position: fixed; top: 80px; right: 20px; z-index: 9999; max-width: 400px;';
        
        const severityText = {
            1: 'Cảnh báo nhẹ',
            2: 'Cảnh báo',
            3: 'Cảnh báo nghiêm trọng',
            4: 'Vi phạm nghiêm trọng'
        };
        
        warningDiv.innerHTML = `
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <h6 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>${severityText[severity]}</h6>
            <p class="mb-1">Phát hiện hành vi vi phạm quy định thi!</p>
            <small>Vi phạm: ${this.violationCount}/${this.maxViolations} lần. Bài thi sẽ tự động nộp nếu vượt quá giới hạn.</small>
        `;
        
        document.body.appendChild(warningDiv);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            warningDiv.remove();
        }, 5000);
        
        // Play warning sound
        this.playWarningSound(severity);
    }

    /**
     * Play warning sound
     */
    playWarningSound(severity) {
        // Optional: Add warning sound
        if (severity >= this.SEVERITY.HIGH) {
            // Play critical sound
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEARKwAAIhYAQACABAAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBTGH0fPTgjMGHm7A7+OZRQ0PVqzn77BdGAg+ltryxG8lBSqAy/DTfzYHImix7O2WQA0OUKXi8bhlHQU2jdf0xnMpBSh+x/HajDwICWq87uycSxATW6/o8KhVFgxKH+H6');
        }
    }

    /**
     * Handle max violations reached
     */
    handleMaxViolations() {
        alert('⚠️ BẠN ĐÃ VI PHẠM QUÁ NHIỀU LẦN!\n\nBài thi sẽ được tự động nộp ngay bây giờ.');
        
        // Auto submit exam
        if (typeof submitExam === 'function') {
            submitExam();
        } else {
            // Fallback: submit form
            const form = document.querySelector('form[action*="submit"]');
            if (form) {
                form.submit();
            }
        }
    }

    /**
     * Show monitoring banner
     */
    showMonitoringBanner() {
        const banner = document.createElement('div');
        banner.id = 'anti-cheating-banner';
        banner.className = 'alert alert-info mb-3';
        banner.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-shield-check fs-4 me-3"></i>
                <div>
                    <strong>Hệ thống chống gian lận đang hoạt động</strong>
                    <p class="mb-0 small">Mọi hành vi vi phạm sẽ được ghi lại. Vi phạm: <strong>${this.violationCount}/${this.maxViolations}</strong></p>
                </div>
            </div>
        `;
        
        const container = document.querySelector('.exam-container') || document.body.firstElementChild;
        container.insertBefore(banner, container.firstChild);
    }

    /**
     * Update violation count display
     */
    updateViolationDisplay() {
        const banner = document.getElementById('anti-cheating-banner');
        if (banner) {
            const countElement = banner.querySelector('strong:last-child');
            if (countElement) {
                countElement.textContent = `${this.violationCount}/${this.maxViolations}`;
                
                // Change color if close to limit
                if (this.violationCount >= this.maxViolations * 0.8) {
                    banner.className = 'alert alert-danger mb-3';
                } else if (this.violationCount >= this.maxViolations * 0.5) {
                    banner.className = 'alert alert-warning mb-3';
                }
            }
        }
    }
}

// Export for use in other scripts
window.AntiCheatingMonitor = AntiCheatingMonitor;
