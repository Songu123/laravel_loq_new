#!/usr/bin/env php
<?php
// Quick check script

echo "Checking violations...\n";
$output = shell_exec('php artisan tinker --execute="echo \'Violations: \' . \App\Models\ExamViolation::count();"');
echo $output . "\n";

echo "\nChecking incomplete attempts...\n";
$output2 = shell_exec('php artisan tinker --execute="echo \'Incomplete: \' . \App\Models\ExamAttempt::whereNull(\'completed_at\')->count();"');
echo $output2 . "\n";

echo "\nDone!\n";
