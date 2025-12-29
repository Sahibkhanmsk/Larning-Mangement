<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;

class StudentCourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::where('is_published', true);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by price
        if ($request->filled('type')) {
            if ($request->type === 'free') {
                $query->where('price', 0);
            } elseif ($request->type === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $courses = $query->with(['instructor', 'category', 'modules'])->latest()->paginate(9);
        $categories = \App\Models\Category::orderBy('name')->get();
        
        // Calculate remaining price for each course after deducting purchased modules
        $user = auth()->user();
        $courses->each(function($course) use ($user) {
            // Get purchased module IDs for this course
            $purchasedModuleIds = $user->enrolledModules()
                ->where('enrollments.course_id', $course->id)
                ->pluck('module_id')
                ->toArray();
            
            // Calculate total price of purchased modules
            $purchasedModulesPrice = $course->modules
                ->whereIn('id', $purchasedModuleIds)
                ->sum('price');
            
            // Calculate remaining course price (use display_price which is sum of all modules)
            $course->remainingPrice = max(0, $course->display_price - $purchasedModulesPrice);
            $course->purchasedModulesPrice = $purchasedModulesPrice;
        });
        
        return view('student.courses.index', compact('courses', 'categories'));
    }

    public function myCourses()
    {
        $user = auth()->user();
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

    public function continue(Course $course)
    {
        $user = auth()->user();

        // Check if user has ANY access to this course (Full or Module)
        $hasAccess = $user->hasRole('admin') || 
                     $user->activeCourses()->where('courses.id', $course->id)->exists();

        if (!$hasAccess) {
            return redirect()->route('student.courses.show', $course->slug);
        }

        $course->load('modules.lessons');
        
        $hasFullAccess = $user->hasRole('admin') || $user->enrolledCourses()->where('course_id', $course->id)->exists();
        $enrolledModuleIds = $user->enrolledModules()->where('enrollments.course_id', $course->id)->pluck('module_id')->toArray();

        // Filter accessible lessons
        $accessibleLessons = $course->modules->filter(function($module) use ($hasFullAccess, $enrolledModuleIds) {
            return $hasFullAccess || in_array($module->id, $enrolledModuleIds);
        })->flatMap(function($module) {
            return $module->lessons;
        });

        if ($accessibleLessons->isEmpty()) {
            return redirect()->route('student.courses.show', $course->slug)->with('info', 'No lessons available yet.');
        }

        // Find first incomplete lesson
        $completedLessonIds = $user->completedLessons()->pluck('lesson_id')->toArray();
        
        $nextLesson = $accessibleLessons->first(function ($lesson) use ($completedLessonIds) {
            return !in_array($lesson->id, $completedLessonIds);
        });

        // Default to first accessible lesson if all completed
        $targetLesson = $nextLesson ?? $accessibleLessons->first();

        return redirect()->route('student.courses.lesson', ['course' => $course->slug, 'lesson' => $targetLesson->slug]);
    }

    public function show(Course $course)
    {
        $user = auth()->user();
        $isEnrolled = $user->hasRole('admin') || $user->enrolledCourses()->where('course_id', $course->id)->exists();
        $pendingPayment = !$user->hasRole('admin') && $user->payments()->where('course_id', $course->id)->where('payment_status', 'pending')->exists();
        
        $course->load('modules.lessons');
        
        // Calculate remaining course price after purchased modules
        $purchasedModuleIds = $user->enrolledModules()
            ->where('enrollments.course_id', $course->id)
            ->pluck('module_id')
            ->toArray();
        
        $purchasedModulesPrice = $course->modules()
            ->whereIn('id', $purchasedModuleIds)
            ->sum('price');
        
        $remainingCoursePrice = max(0, $course->display_price - $purchasedModulesPrice);
        
        // Load completed lesson IDs for progress check
        $completedLessonIds = $user->completedLessons()->pluck('lesson_id')->toArray();
        
        return view('student.courses.show', compact('course', 'isEnrolled', 'pendingPayment', 'completedLessonIds', 'remainingCoursePrice'));
    }

    public function completeLesson(Course $course, \App\Models\Lesson $lesson)
    {
        $user = auth()->user();
        
        // Authorization check
        $hasAccess = $user->hasRole('admin') || 
                     $user->enrolledCourses()->where('course_id', $course->id)->exists() ||
                     $user->enrolledModules()->where('module_id', $lesson->module_id)->exists();

        if (!$hasAccess) {
            return back()->with('error', 'You must be enrolled to track progress.');
        }

        $user->completedLessons()->toggle($lesson->id);

        $status = $user->completedLessons()->where('lesson_id', $lesson->id)->exists() ? 'completed' : 'uncompleted';
        
        return back()->with('success', "Lesson marked as {$status}!");
    }

    public function lesson(Course $course, \App\Models\Lesson $lesson)
    {
        $this->authorize('view', $lesson);

        $course->load('modules.lessons');
        
        return view('student.courses.lesson', compact('course', 'lesson'));
    }

    public function enroll(Course $course)
    {
        $user = auth()->user();
        
        if ($user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            return back()->with('info', 'You are already enrolled in this course.');
        }

        // If course is paid, redirect to checkout
        if ($course->price > 0) {
            return redirect()->route('student.payments.checkout', $course->slug);
        }

        // If free, enroll immediately
        $user->enrolledCourses()->attach($course->id);

        return redirect()->route('student.courses.show', $course->slug)->with('success', 'Successfully enrolled! Start learning.');
    }
}
