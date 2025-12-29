<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Module;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function store(Request $request, Module $module)
    {
        $this->authorize('update', $module->course);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'video_url' => 'nullable|url',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:20480',
            'notes' => 'nullable|file|mimetypes:application/pdf|max:5120',
        ]);

        $lesson = $module->lessons()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'video_url' => $validated['video_url'],
        ]);

        if ($request->hasFile('video_file')) {
            $lesson->addMediaFromRequest('video_file')->toMediaCollection('videos');
        }

        if ($request->hasFile('notes')) {
            $lesson->addMediaFromRequest('notes')->toMediaCollection('notes');
        }

        return back()->with('success', 'Lesson added successfully.');
    }

    public function destroy(Lesson $lesson)
    {
        $this->authorize('update', $lesson->module->course);
        $lesson->delete();
        return back()->with('success', 'Lesson deleted successfully.');
    }
}
