<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->hasRole('admin')) {
            $stats = [
                'users' => \App\Models\User::count(),
                'courses' => \App\Models\Course::count(),
                'payments' => \App\Models\Payment::count(),
                'revenue' => \App\Models\Payment::where('payment_status', 'approved')->sum('amount'),
            ];
            $recentPayments = \App\Models\Payment::with(['user', 'course'])->latest()->limit(5)->get();
            return view('dashboard.admin', compact('stats', 'recentPayments'));
        }

        if ($user->hasRole('teacher')) {
            $courses = $user->courses()->withCount('students')->get();
            $totalStudents = \App\Models\User::whereHas('enrolledCourses', function($q) use ($user) {
                $q->whereIn('course_id', $user->courses()->pluck('id'));
            })->count();

            return view('dashboard.teacher', compact('courses', 'totalStudents'));
        }

        // Student: Enrolled courses with progress
        $enrolledCourses = $user->activeCourses()->with(['instructor', 'modules.lessons'])->get();
        
        $enrolledCourses->each(function($course) use ($user) {
            $course->hasFullAccess = $user->enrolledCourses()->where('course_id', $course->id)->exists();
            
            // For progress calculation, we only count lessons they actually have access to
            $userModules = $user->enrolledModules()->where('enrollments.course_id', $course->id)->pluck('module_id')->toArray();
            
            $accessibleLessons = $course->modules->filter(function($m) use ($course, $userModules) {
                return $course->hasFullAccess || in_array($m->id, $userModules);
            })->flatMap(fn($m) => $m->lessons);

            $totalLessons = $accessibleLessons->count();
            
            if ($totalLessons > 0) {
                $completedCount = $user->completedLessons()
                    ->whereIn('lesson_id', $accessibleLessons->pluck('id'))
                    ->count();
                $course->progress = round(($completedCount / $totalLessons) * 100);
            } else {
                $course->progress = 0;
            }
        });

        return view('dashboard', compact('enrolledCourses'));
    }
}
