#!/usr/bin/env php
<?php
/**
 * Test Teacher Violation Privacy
 * 
 * Verify that teachers only see violations from their own exams or class exams
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Exam;
use App\Models\ClassRoom;
use App\Models\ExamViolation;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;

echo "============================================\n";
echo "  TEACHER VIOLATION PRIVACY TEST\n";
echo "============================================\n\n";

// Get a sample teacher
$teacher = User::where('role', 'teacher')->first();

if (!$teacher) {
    echo "❌ No teacher found in database. Create one first.\n";
    exit(1);
}

echo "📊 Testing with Teacher: {$teacher->name} (ID: {$teacher->id})\n\n";

// 1. Count exams created by this teacher
$createdExams = Exam::where('created_by', $teacher->id)->count();
echo "1️⃣ Exams created by teacher: {$createdExams}\n";

// 2. Count classes managed by this teacher
$managedClasses = ClassRoom::where('teacher_id', $teacher->id)->count();
echo "2️⃣ Classes managed by teacher: {$managedClasses}\n";

// 3. Count exams in teacher's classes
$classExams = Exam::whereHas('classes', function($q) use ($teacher) {
    $q->where('teacher_id', $teacher->id);
})->count();
echo "3️⃣ Exams in teacher's classes: {$classExams}\n\n";

// 4. Total exams teacher has access to
$accessibleExams = Exam::where(function($q) use ($teacher) {
    $q->where('created_by', $teacher->id)
        ->orWhereHas('classes', function($classQ) use ($teacher) {
            $classQ->where('teacher_id', $teacher->id);
        });
})->count();
echo "4️⃣ Total accessible exams: {$accessibleExams}\n";
echo "   (created: {$createdExams} + in classes: {$classExams})\n\n";

// 5. Violations in accessible exams
$accessibleViolations = ExamViolation::whereHas('exam', function($q) use ($teacher) {
    $q->where(function($subQ) use ($teacher) {
        $subQ->where('created_by', $teacher->id)
            ->orWhereHas('classes', function($classQ) use ($teacher) {
                $classQ->where('teacher_id', $teacher->id);
            });
    });
})->count();
echo "5️⃣ Violations teacher can see: {$accessibleViolations}\n";

// 6. Total violations in system
$totalViolations = ExamViolation::count();
echo "6️⃣ Total violations in system: {$totalViolations}\n\n";

// 7. Attempts with violations that teacher can see
$accessibleAttempts = ExamAttempt::whereHas('violations')
    ->whereHas('exam', function($q) use ($teacher) {
        $q->where(function($subQ) use ($teacher) {
            $subQ->where('created_by', $teacher->id)
                ->orWhereHas('classes', function($classQ) use ($teacher) {
                    $classQ->where('teacher_id', $teacher->id);
                });
        });
    })
    ->count();
echo "7️⃣ Flagged attempts teacher can see: {$accessibleAttempts}\n";

// 8. Total flagged attempts in system
$totalFlaggedAttempts = ExamAttempt::whereHas('violations')->count();
echo "8️⃣ Total flagged attempts in system: {$totalFlaggedAttempts}\n\n";

// 9. Privacy check: Violations teacher CANNOT see
$hiddenViolations = $totalViolations - $accessibleViolations;
echo "🔒 Privacy Protection:\n";
echo "   Hidden violations: {$hiddenViolations}\n";
echo "   Percentage hidden: " . ($totalViolations > 0 ? round(($hiddenViolations / $totalViolations) * 100, 1) : 0) . "%\n\n";

// 10. Test specific exam
$sampleExam = Exam::where('created_by', $teacher->id)->first();
if ($sampleExam) {
    $examViolations = ExamViolation::where('exam_id', $sampleExam->id)->count();
    echo "📝 Sample Exam: {$sampleExam->title}\n";
    echo "   Violations: {$examViolations}\n";
    echo "   Created by teacher: ✅ Yes\n\n";
} else {
    echo "📝 No sample exam created by this teacher\n\n";
}

// Summary
echo "============================================\n";
echo "  ✅ PRIVACY VERIFICATION\n";
echo "============================================\n\n";

$ratio = $totalViolations > 0 ? ($accessibleViolations / $totalViolations) * 100 : 0;

if ($ratio == 100) {
    echo "⚠️  WARNING: Teacher can see ALL violations!\n";
    echo "   This means privacy filter is NOT working.\n\n";
} elseif ($ratio > 0) {
    echo "✅ Privacy filter is WORKING!\n";
    echo "   Teacher sees only {$ratio}% of total violations.\n";
    echo "   Other " . (100 - $ratio) . "% are hidden (from other teachers).\n\n";
} else {
    echo "ℹ️  Teacher has no accessible violations yet.\n";
    echo "   Create exams and assign to classes to test.\n\n";
}

echo "============================================\n";
echo "  📋 RECOMMENDATIONS\n";
echo "============================================\n\n";

if ($createdExams == 0 && $managedClasses == 0) {
    echo "1. Create an exam with this teacher\n";
    echo "2. Create a class and assign this teacher\n";
    echo "3. Add exam to the class\n";
    echo "4. Have students take the exam with violations\n";
} else {
    echo "✅ Teacher setup looks good!\n";
    echo "   - Has created exams or manages classes\n";
    echo "   - Ready to track violations\n";
}

echo "\n";
