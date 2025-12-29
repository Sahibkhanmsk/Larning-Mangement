<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Course::class);

        $query = Course::withCount('students');
        
        if (!auth()->user()->hasRole('admin')) {
            $query->where('instructor_id', auth()->id());
        }

        if ($request->has('trashed')) {
            $query->onlyTrashed();
        }

        $courses = $query->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $this->authorize('create', Course::class);
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        // Set default values for price and category_id
        $validated['price'] = 0;
        $validated['category_id'] = null;

        $course = auth()->user()->courses()->create($validated);

        if ($request->hasFile('thumbnail')) {
            $course->addMediaFromRequest('thumbnail')->toMediaCollection('thumbnails');
        }

        return redirect()->route('courses.modules', $course)->with('success', 'Course created successfully. Now add some modules!');
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'is_published' => 'boolean',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $course->update($validated);

        if ($request->hasFile('thumbnail')) {
            $course->addMediaFromRequest('thumbnail')->toMediaCollection('thumbnails');
        }

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy($id)
    {
        $course = Course::withTrashed()->findOrFail($id);
        $this->authorize('delete', $course);

        if ($course->trashed()) {
            $course->forceDelete();
            return back()->with('success', 'Course permanently deleted.');
        }

        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course moved to Recycle Bin.');
    }

    public function restore($id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $this->authorize('delete', $course);
        $course->restore();
        return back()->with('success', 'Course restored successfully.');
    }

    public function modules(Course $course)
    {
        $this->authorize('update', $course);
        $course->load('modules.lessons');
        return view('courses.modules', compact('course'));
    }

    public function storeModule(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'heading' => 'nullable|max:255',
            'description' => 'nullable',
            'study_hours' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'module_pdf' => 'nullable|file|mimes:pdf|max:5120', // 5MB max
        ]);

        $module = $course->modules()->create($validated);

        // Handle PDF upload
        if ($request->hasFile('module_pdf')) {
            $module->addMediaFromRequest('module_pdf')
                   ->toMediaCollection('module_pdfs');
        }

        return back()->with('success', 'Module added successfully.');
    }

    public function destroyModule(Module $module)
    {
        $course = $module->course;
        $this->authorize('update', $course);
        
        // Delete all lessons in this module (cascade will handle media)
        $module->lessons()->delete();
        
        // Delete the module
        $module->delete();
        
        return back()->with('success', 'Module and all its lessons deleted successfully.');
    }
}
