<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // LIST course milik teacher ini
    public function index()
    {
        $courses = Course::where('teacher_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('teacher.courses.index', compact('courses'));
    }

    // FORM create
    public function create()
    {
        $categories = Category::all();

        return view('teacher.courses.create', compact('categories'));
    }

    // SIMPAN course baru (teacher_id = user login)
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'category_id' => 'required|exists:categories,id',
        ]);

        Course::create([
            'name'        => $request->name,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'teacher_id'  => auth()->id(),
            'category_id' => $request->category_id,
            'is_active'   => true, // default aktif
        ]);

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Course berhasil dibuat.');
    }

    // FORM edit (hanya miliknya)
    public function edit(Course $course)
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();

        return view('teacher.courses.edit', compact('course', 'categories'));
    }

    // UPDATE (hanya miliknya, bisa ubah status aktif/non-aktif)
    public function update(Request $request, Course $course)
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'category_id' => 'required|exists:categories,id',
            'is_active'   => 'nullable|boolean',
        ]);

        $course->update([
            'name'        => $request->name,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'category_id' => $request->category_id,
            'is_active'   => $request->boolean('is_active', $course->is_active),
        ]);

        return redirect()->route('teacher.courses.index')
            ->with('success', 'Course berhasil diupdate.');
    }

    // DELETE (hanya course miliknya)
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }

}
