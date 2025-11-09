<?php

/**
 * Test Script for Violation Tracking Fix
 * 
 * Run: php test-violation-fix.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ExamViolation;
use App\Models\ExamAttempt;
use App\Models\Exam;
use App\Models\User;

echo "============================================\n";
echo "  VIOLATION TRACKING FIX - TEST SCRIPT\n";
echo "============================================\n\n";

// Test 1: Count current violations
echo "📊 Test 1: Checking current violations in database...\n";
$violationCount = ExamViolation::count();
echo "   Result: {$violationCount} violations found\n\n";

// Test 2: Check if any incomplete attempts exist
echo "📊 Test 2: Checking incomplete attempts (completed_at = null)...\n";
$incompleteAttempts = ExamAttempt::whereNull('completed_at')->count();
echo "   Result: {$incompleteAttempts} incomplete attempts\n\n";

// Test 3: Get latest attempt with violations
echo "📊 Test 3: Latest attempt with violations...\n";
$latestAttemptWithViolations = ExamAttempt::has('violations')
    ->with('violations', 'student', 'exam')
    ->latest()
    ->first();

if ($latestAttemptWithViolations) {
    echo "   Attempt ID: {$latestAttemptWithViolations->id}\n";
    echo "   Student: {$latestAttemptWithViolations->student->name}\n";
    echo "   Exam: {$latestAttemptWithViolations->exam->title}\n";
    echo "   Violations: {$latestAttemptWithViolations->violations->count()}\n";
    echo "   Started: {$latestAttemptWithViolations->started_at}\n";
    echo "   Completed: " . ($latestAttemptWithViolations->completed_at ?? 'NOT COMPLETED YET') . "\n\n";
} else {
    echo "   No attempts with violations found yet.\n\n";
}

// Test 4: Show violation types distribution
echo "📊 Test 4: Violation types distribution...\n";
$violationsByType = ExamViolation::selectRaw('violation_type, COUNT(*) as count')
    ->groupBy('violation_type')
    ->get();

if ($violationsByType->count() > 0) {
    foreach ($violationsByType as $vType) {
        echo "   - {$vType->violation_type}: {$vType->count}\n";
    }
    echo "\n";
} else {
    echo "   No violations recorded yet.\n\n";
}

// Test 5: Show severity distribution
echo "📊 Test 5: Severity distribution...\n";
$violationsBySeverity = ExamViolation::selectRaw('severity, COUNT(*) as count')
    ->groupBy('severity')
    ->orderBy('severity', 'desc')
    ->get();

if ($violationsBySeverity->count() > 0) {
    $severityLabels = [
        1 => 'Low',
        2 => 'Medium',
        3 => 'High',
        4 => 'Critical'
    ];
    
    foreach ($violationsBySeverity as $vSeverity) {
        $label = $severityLabels[$vSeverity->severity] ?? 'Unknown';
        echo "   - Severity {$vSeverity->severity} ({$label}): {$vSeverity->count}\n";
    }
    echo "\n";
} else {
    echo "   No violations recorded yet.\n\n";
}

// Test 6: Latest violations
echo "📊 Test 6: Latest 5 violations...\n";
$latestViolations = ExamViolation::with('student', 'exam', 'attempt')
    ->latest()
    ->take(5)
    ->get();

if ($latestViolations->count() > 0) {
    foreach ($latestViolations as $v) {
        echo "   [{$v->created_at}] ";
        echo "{$v->student->name} - ";
        echo "{$v->violation_type} - ";
        echo "Severity: {$v->severity} - ";
        echo "{$v->description}\n";
    }
    echo "\n";
} else {
    echo "   No violations recorded yet.\n\n";
}

// Instructions for manual testing
echo "============================================\n";
echo "  📝 MANUAL TESTING INSTRUCTIONS\n";
echo "============================================\n\n";

echo "1. Đăng nhập student account\n";
echo "2. Vào một bài thi bất kỳ và bắt đầu làm bài\n";
echo "3. Thực hiện các hành động vi phạm:\n";
echo "   - Chuyển tab (Ctrl+Tab)\n";
echo "   - Copy text (Ctrl+C)\n";
echo "   - Click chuột phải\n";
echo "   - Nhấn F12\n";
echo "   - Thoát fullscreen\n\n";

echo "4. Quan sát:\n";
echo "   - Toast notifications xuất hiện\n";
echo "   - Counter vi phạm tăng lên\n\n";

echo "5. Kiểm tra database:\n";
echo "   php artisan tinker\n";
echo "   >>> \\App\\Models\\ExamViolation::count()\n";
echo "   >>> \\App\\Models\\ExamViolation::latest()->first()\n\n";

echo "6. Xem qua Teacher Dashboard:\n";
echo "   - Đăng nhập teacher\n";
echo "   - Menu: An toàn & Bảo mật → Vi phạm & Gian lận\n";
echo "   - Xem danh sách và chi tiết\n\n";

echo "============================================\n";
echo "  ✅ TEST COMPLETE\n";
echo "============================================\n";
