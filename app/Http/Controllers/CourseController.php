<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $this->visibleCoursesQuery($request->user())
            ->latest()
            ->latest('id')
            ->get();

        return view('course.list', compact('courses'));
    }

    /**
     * Search permitted courses by name and return JSON results.
     */
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));

        $courses = $this->visibleCoursesQuery($request->user())
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->latest()
            ->latest('id')
            ->get();

        return response()->json($courses);
    }

    /**
     * Build the base course query scoped by Workshop 4 ownership rules.
     */
    private function visibleCoursesQuery(User $user): Builder
    {
        if ($user->role === 'admin') {
            return Course::query()->with('user:id,name');
        }

        return Course::query()->where('user_id', $user->id);
    }

    public function create()
    {
        return view('course.create', ['course' => new Course]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Treat missing checkbox as false
        $validated['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules($course));

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Validation rules shared by store and update.
     */
    private function rules(?Course $course = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['boolean'],
        ];
    }
}
