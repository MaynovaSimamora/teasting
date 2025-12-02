<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // LIST semua course
    public function index()
    {
        $courses = Course::with(['teacher', 'category'])
            ->latest()
            ->paginate(10);

        return view('admin.courses.index', compact('courses'));
    }

    // FORM create
    public function create()
    {
        $teachers   = User::where('role', 'teacher')->where('is_active', true)->get();
        $categories = Category::all();

        return view('admin.courses.create', compact('teachers', 'categories'));
    }

    // SIMPAN course baru
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'teacher_id'  => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        Course::create([
            'name'        => $request->name,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'teacher_id'  => $request->teacher_id,
            'category_id' => $request->category_id,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course berhasil dibuat.');
    }

    // FORM edit
    public function edit(Course $course)
    {
        $teachers   = User::where('role', 'teacher')->where('is_active', true)->get();
        $categories = Category::all();

        return view('admin.courses.edit', compact('course', 'teachers', 'categories'));
    }

    // UPDATE course
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'teacher_id'  => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'is_active'   => 'nullable|boolean',
        ]);

        $course->update([
            'name'        => $request->name,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'teacher_id'  => $request->teacher_id,
            'category_id' => $request->category_id,
            'is_active'   => $request->boolean('is_active', false),
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course berhasil diupdate.');
    }

    // DELETE course (admin boleh hapus semua)
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }
}
