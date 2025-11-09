<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAttemptAnswer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    /**
     * Display student dashboard
     */
    public function dashboard()
    {
        $userId = auth()->id();

        // Basic Statistics
        $availableExams = Exam::active()->public()->count();
        $completedExams = ExamAttempt::forUser($userId)->completed()->count();
        $totalExams = Exam::active()->public()->count();
        
        $averageScore = ExamAttempt::forUser($userId)->completed()->avg('percentage') ?? 0;
        $highestScore = ExamAttempt::forUser($userId)->completed()->max('percentage') ?? 0;
        $passedExams = ExamAttempt::forUser($userId)->passed()->count();
        
        // Advanced Analytics
        // Learning Streak (consecutive days with at least 1 exam)
        $learningStreak = $this->calculateLearningStreak($userId);
        
        // Today's completed exams
        $todayExamsCompleted = ExamAttempt::forUser($userId)
            ->whereDate('completed_at', today())
            ->count();
        
        // New exams this week
        $newExamsThisWeek = Exam::active()
            ->public()
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();
        
        // Last month average for comparison
        $lastMonthAverage = ExamAttempt::forUser($userId)
            ->completed()
            ->where('completed_at', '>=', now()->subMonth())
            ->where('completed_at', '<', now())
            ->avg('percentage') ?? 0;
        
        // High score count (90+)
        $highScoreCount = ExamAttempt::forUser($userId)
            ->completed()
            ->where('percentage', '>=', 90)
            ->count();
        
        // Recent exams
        $recentExams = Exam::active()
            ->public()
            ->with(['category', 'creator'])
            ->withCount('questions')
            ->latest()
            ->take(5)
            ->get();

        // Recent results
        $recentResults = ExamAttempt::forUser($userId)
            ->with('exam.category')
            ->completed()
            ->latest()
            ->take(5)
            ->get();

        // Categories with exam count
        $categories = Category::withCount(['exams' => function($query) {
            $query->active()->public();
        }])
        ->having('exams_count', '>', 0)
        ->get();

        // Ranking & Percentile
        $allUsers = ExamAttempt::select('user_id', DB::raw('AVG(percentage) as avg_score'))
            ->groupBy('user_id')
            ->orderByDesc('avg_score')
            ->pluck('user_id');
        
        $ranking = $allUsers->search($userId);
        $ranking = $ranking !== false ? $ranking + 1 : null;
        
        $totalUsers = $allUsers->count();
        $rankPercentage = $ranking && $totalUsers > 0 
            ? round(($ranking / $totalUsers) * 100) 
            : 0;

        // Chart Data - Last 7 days study progress
        $chartData = [
            '7days' => $this->getStudyChartData($userId, 7),
            '30days' => $this->getStudyChartData($userId, 30),
            '3months' => $this->getStudyChartData($userId, 90),
            '1year' => $this->getStudyChartData($userId, 365)
        ];
        
        // Debug: Ensure data is valid
        if (empty($chartData['7days']['labels'])) {
            // Use sample data if no real data
            $chartData = [
                '7days' => [
                    'labels' => ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'],
                    'examCounts' => [0, 0, 0, 0, 0, 0, 0],
                    'averageScores' => [0, 0, 0, 0, 0, 0, 0]
                ],
                '30days' => [
                    'labels' => [],
                    'examCounts' => [],
                    'averageScores' => []
                ],
                '3months' => [
                    'labels' => [],
                    'examCounts' => [],
                    'averageScores' => []
                ],
                '1year' => [
                    'labels' => [],
                    'examCounts' => [],
                    'averageScores' => []
                ]
            ];
        }

        return view('student.dashboard', compact(
            'availableExams',
            'completedExams',
            'totalExams',
            'averageScore',
            'highestScore',
            'passedExams',
            'recentExams',
            'recentResults',
            'categories',
            'ranking',
            'learningStreak',
            'todayExamsCompleted',
            'newExamsThisWeek',
            'lastMonthAverage',
            'highScoreCount',
            'rankPercentage',
            'chartData'
        ));
    }
    
    /**
     * Get study chart data for specified number of days
     */
    public function getStudyChartData($userId, $days = 7)
    {
        $labels = [];
        $examCounts = [];
        $averageScores = [];
        
        // Determine grouping based on period
        if ($days <= 7) {
            // Show individual days for 7 days
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i);
                
                // Use Carbon's dayOfWeek (0=Sunday, 6=Saturday)
                $dayOfWeek = $date->dayOfWeek;
                $shortDays = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
                $labels[] = $shortDays[$dayOfWeek];
                
                // Count exams completed on this day
                $dayAttempts = ExamAttempt::forUser($userId)
                    ->whereDate('completed_at', $date->toDateString())
                    ->get();
                
                $examCounts[] = $dayAttempts->count();
                $averageScores[] = round($dayAttempts->avg('percentage') ?? 0, 1);
            }
        } elseif ($days <= 30) {
            // Show individual days for 30 days
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $labels[] = $date->format('d/m');
                
                // Count exams completed on this day
                $dayAttempts = ExamAttempt::forUser($userId)
                    ->whereDate('completed_at', $date->toDateString())
                    ->get();
                
                $examCounts[] = $dayAttempts->count();
                $averageScores[] = round($dayAttempts->avg('percentage') ?? 0, 1);
            }
        } elseif ($days <= 90) {
            // Group by week for 3 months (up to 90 days)
            $weeks = ceil($days / 7);
            for ($i = $weeks - 1; $i >= 0; $i--) {
                $startDate = now()->subWeeks($i + 1)->startOfWeek();
                $endDate = now()->subWeeks($i)->endOfWeek();
                
                // Only show if within range
                if ($startDate->diffInDays(now()) <= $days) {
                    $labels[] = $startDate->format('d/m') . '-' . $endDate->format('d/m');
                    
                    // Count exams completed in this week
                    $weekAttempts = ExamAttempt::forUser($userId)
                        ->whereBetween('completed_at', [$startDate, $endDate])
                        ->get();
                    
                    $examCounts[] = $weekAttempts->count();
                    $averageScores[] = round($weekAttempts->avg('percentage') ?? 0, 1);
                }
            }
        } else {
            // Group by month for 1 year (365 days)
            $months = 12;
            for ($i = $months - 1; $i >= 0; $i--) {
                $startDate = now()->subMonths($i + 1)->startOfMonth();
                $endDate = now()->subMonths($i)->endOfMonth();
                
                // Month label (e.g., "T1", "T2", ... "T12")
                $labels[] = 'T' . ($endDate->month);
                
                // Count exams completed in this month
                $monthAttempts = ExamAttempt::forUser($userId)
                    ->whereBetween('completed_at', [$startDate, $endDate])
                    ->get();
                
                $examCounts[] = $monthAttempts->count();
                $averageScores[] = round($monthAttempts->avg('percentage') ?? 0, 1);
            }
        }
        
        return [
            'labels' => $labels,
            'examCounts' => $examCounts,
            'averageScores' => $averageScores
        ];
    }
    
    /**
     * Calculate learning streak (consecutive days with exams)
     */
    private function calculateLearningStreak($userId)
    {
        $attempts = ExamAttempt::forUser($userId)
            ->completed()
            ->orderByDesc('completed_at')
            ->pluck('completed_at')
            ->map(function($date) {
                return $date->format('Y-m-d');
            })
            ->unique()
            ->values();

        if ($attempts->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $currentDate = today();

        // Check if there's activity today or yesterday
        if (!$attempts->contains($currentDate->format('Y-m-d')) && 
            !$attempts->contains($currentDate->copy()->subDay()->format('Y-m-d'))) {
            return 0;
        }

        foreach ($attempts as $date) {
            if ($date == $currentDate->format('Y-m-d')) {
                $streak++;
                $currentDate = $currentDate->subDay();
            } elseif ($date == $currentDate->format('Y-m-d')) {
                $streak++;
                $currentDate = $currentDate->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Display all available exams
     */
    public function exams(Request $request)
    {
        $query = Exam::active()
            ->public()
            ->with(['category', 'creator'])
            ->withCount('questions');

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by difficulty
        if ($request->filled('difficulty')) {
            $query->where('difficulty_level', $request->difficulty);
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'popular':
                $query->withCount('attempts')->orderByDesc('attempts_count');
                break;
            case 'easiest':
                $query->orderBy('difficulty_level', 'asc');
                break;
            case 'hardest':
                $query->orderBy('difficulty_level', 'desc');
                break;
            default: // newest
                $query->latest();
        }

        $exams = $query->paginate(12)->withQueryString();

        // Add user's attempt info to each exam - OPTIMIZED to prevent N+1
        $userId = auth()->id();
        $examIds = $exams->pluck('id');
        
        // Fetch all attempts for these exams in one query
        $userAttempts = ExamAttempt::whereIn('exam_id', $examIds)
            ->where('user_id', $userId)
            ->select('exam_id', 'id', 'percentage', 'created_at')
            ->latest()
            ->get()
            ->groupBy('exam_id')
            ->map->first(); // Get only the latest attempt per exam
        
        // Fetch attempt counts for all exams in one query
        $attemptCounts = ExamAttempt::whereIn('exam_id', $examIds)
            ->select('exam_id', DB::raw('COUNT(*) as count'))
            ->groupBy('exam_id')
            ->pluck('count', 'exam_id');
        
        $exams->each(function($exam) use ($userAttempts, $attemptCounts) {
            $exam->my_attempt = $userAttempts->get($exam->id);
            $exam->attempts_count = $attemptCounts->get($exam->id, 0);
            $exam->is_new = $exam->created_at->isAfter(now()->subDays(7));
            $exam->canTake = $this->canTakeExam($exam);
        });

        $categories = Category::all();

        return view('student.exams.index', compact('exams', 'categories'));
    }

    /**
     * Show exam details
     */
    public function show(Exam $exam)
    {
        $exam->load(['category', 'creator', 'questions']);

        // Get user's previous attempts
        $myAttempts = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $canTake = $this->canTakeExam($exam);

        $exam->attempts_count = ExamAttempt::where('exam_id', $exam->id)->count();

        return view('student.exams.show', compact('exam', 'myAttempts', 'canTake'));
    }

    /**
     * Start taking an exam
     */
    public function take(Exam $exam)
    {
        // Check if can take
        if (!$this->canTakeExam($exam)) {
            return redirect()->route('student.exams.show', $exam)
                ->with('error', 'Bạn không thể thi đề thi này lúc này.');
        }

        // Load questions with answers
        $questions = $exam->questions()->with('answers')->get();

        // Randomize if needed
        if ($exam->randomize_questions) {
            $questions = $questions->shuffle();
        }

        // Create attempt when starting the exam (for violation tracking)
        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => auth()->id(),
            'total_questions' => $questions->count(),
            'started_at' => now(),
            'completed_at' => null, // Will be set when submitting
            'time_spent' => 0, // Will be calculated when submitting
        ]);

        return view('student.exams.take', compact('exam', 'questions', 'attempt'));
    }

    /**
     * Submit exam answers
     */
    public function submit(Request $request, Exam $exam)
    {
        DB::beginTransaction();
        
        try {
            // Get all questions first
            $questions = $exam->questions()->with('answers')->get();
            
            // Get the existing attempt (created when starting the exam)
            $attempt = ExamAttempt::where('id', $request->attempt_id)
                ->where('user_id', auth()->id())
                ->where('exam_id', $exam->id)
                ->firstOrFail();
            
            // Update attempt completion details
            $attempt->update([
                'completed_at' => now(),
                'time_spent' => $request->time_spent ?? 0,
            ]);

            // Process each answer
            foreach ($questions as $question) {
                $userAnswer = $request->input('answers.' . $question->id);

                $attemptAnswer = ExamAttemptAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'answer_id' => in_array($question->question_type, ['multiple_choice', 'true_false']) 
                        ? $userAnswer 
                        : null,
                    'answer_text' => in_array($question->question_type, ['short_answer', 'essay']) 
                        ? $userAnswer 
                        : null,
                ]);

                // Check correctness
                $attemptAnswer->checkCorrectness();
            }

            // Calculate final score
            $attempt->calculateScore();

            DB::commit();

            // Notify student (and optionally teacher) that the exam is completed
            try {
                $user = auth()->user();
                // Send notification to student
                Notification::send($user, new \App\Notifications\ExamCompletedNotification(
                    attemptId: $attempt->id,
                    examId: $exam->id,
                    examTitle: $exam->title ?? ('Exam #'.$exam->id),
                    correctAnswers: (int) $attempt->correct_answers,
                    totalQuestions: (int) $attempt->total_questions,
                    percentage: (float) $attempt->percentage,
                ));

                // Optionally notify exam creator/teacher
                if ($exam->creator && $exam->creator->id !== $user->id) {
                    Notification::send($exam->creator, new \App\Notifications\ExamCompletedNotification(
                        attemptId: $attempt->id,
                        examId: $exam->id,
                        examTitle: $exam->title ?? ('Exam #'.$exam->id),
                        correctAnswers: (int) $attempt->correct_answers,
                        totalQuestions: (int) $attempt->total_questions,
                        percentage: (float) $attempt->percentage,
                    ));
                }
            } catch (\Throwable $notifyError) {
                // Avoid breaking the user flow if notification fails; log only
                report($notifyError);
            }

            // Flash detailed result info
            $resultMessage = sprintf(
                'Bài thi đã được nộp thành công! Bạn đạt %.1f%% (%d/%d câu đúng)',
                $attempt->percentage,
                $attempt->correct_answers,
                $attempt->total_questions
            );

            return redirect()->route('student.results.show', $attempt)
                ->with('success', $resultMessage)
                ->with('attempt_id', $attempt->id)
                ->with('show_confetti', $attempt->percentage >= 80);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('student.exams.show', $exam)
                ->with('error', 'Có lỗi xảy ra khi nộp bài: ' . $e->getMessage());
        }
    }

    /**
     * Show exam history
     */
    public function history(Request $request)
    {
        $userId = auth()->id();

        $query = ExamAttempt::forUser($userId)
            ->with(['exam.category'])
            ->completed();

        // Search
        if ($request->filled('search')) {
            $query->whereHas('exam', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('exam', function($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        // Filter by result
        if ($request->filled('result')) {
            if ($request->result == 'passed') {
                $query->passed();
            } elseif ($request->result == 'failed') {
                $query->failed();
            }
        }

        $attempts = $query->latest()->paginate(15)->withQueryString();

        // Statistics
        $totalAttempts = ExamAttempt::forUser($userId)->completed()->count();
        $passedAttempts = ExamAttempt::forUser($userId)->passed()->count();
        $averageScore = ExamAttempt::forUser($userId)->completed()->avg('percentage') ?? 0;
        $highestScore = ExamAttempt::forUser($userId)->completed()->max('percentage') ?? 0;

        $categories = Category::all();

        return view('student.history', compact(
            'attempts',
            'totalAttempts',
            'passedAttempts',
            'averageScore',
            'highestScore',
            'categories'
        ));
    }

    /**
     * Show exam result details
     */
    public function resultDetail(ExamAttempt $attempt)
    {
        // Authorize
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền xem kết quả này.');
        }

        $attempt->load([
            'exam.category',
            'exam.creator',
            'answers.question.answers',
            'answers.answer'
        ]);

        return view('student.results.show', compact('attempt'));
    }

    /**
     * Check if user can take the exam
     */
    private function canTakeExam(Exam $exam): bool
    {
        // Check if active and public
        if (!$exam->is_active || !$exam->is_public) {
            return false;
        }

        // Check start time
        if ($exam->start_time && $exam->start_time->isFuture()) {
            return false;
        }

        // Check end time
        if ($exam->end_time && $exam->end_time->isPast()) {
            return false;
        }

        return true;
    }
}
