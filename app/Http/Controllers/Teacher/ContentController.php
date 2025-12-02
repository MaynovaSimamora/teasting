<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index()
    {
        $contents = Content::whereHas('course', function($q) {
            $q->where('teacher_id', auth()->id());
        })->with('course')->paginate(10);

        return view('teacher.contents.index', compact('contents'));
    }

    public function create(Request $request)
    {
        $courses = Course::where('teacher_id', auth()->id())->get();
        $course = null;
        
        if ($request->course_id) {
            $course = Course::where('id', $request->course_id)
                ->where('teacher_id', auth()->id())
                ->first();
        }

        return view('teacher.contents.create', compact('courses', 'course'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $maxOrder = Content::where('course_id', $course->id)->max('order') ?? -1;

        Content::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'body' => $request->body,
            'order' => $maxOrder + 1,
        ]);

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Materi berhasil ditambahkan!');
    }

    public function edit(Content $content)
    {
        // content hanya boleh diedit oleh teacher pemilik course
        if ($content->course->teacher_id !== auth()->id()) {
            abort(403);
        }

        return view('teacher.contents.edit', compact('content'));
    }

    public function update(Request $request, Content $content)
    {
        if ($content->course->teacher_id !== auth()->id()) {
            abort(403);
        }

        // VALIDASI: judul & isi materi wajib diisi
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        // Hanya ubah judul & isi materi
        $content->update([
            'title' => $request->title,
            'body'  => $request->body,
        ]);

        return redirect()->route('teacher.courses.show', $content->course)
            ->with('success', 'Materi berhasil diupdate.');
    }

    public function destroy(Content $content)
    {
        if ($content->course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $course = $content->course;
        $content->delete();

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Materi berhasil dihapus!');
    }
}
