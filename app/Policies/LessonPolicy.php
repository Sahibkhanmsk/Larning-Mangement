<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LessonPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Lesson $lesson): bool
    {
        // Allowed if admin
        if ($user->hasRole('admin')) return true;

        // Allowed if instructor of the course
        if ($user->id === $lesson->module->course->instructor_id) return true;

        // Allowed if enrolled in course
        if ($user->enrolledCourses()->where('course_id', $lesson->module->course_id)->exists()) return true;

        // Allowed if enrolled in module
        if ($user->enrolledModules()->where('module_id', $lesson->module_id)->exists()) return true;

        // Allowed if preview
        return $lesson->is_preview;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('teacher');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Lesson $lesson): bool
    {
        return $user->id === $lesson->module->course->instructor_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Lesson $lesson): bool
    {
        return $user->id === $lesson->module->course->instructor_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Lesson $lesson): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Lesson $lesson): bool
    {
        return false;
    }
}
