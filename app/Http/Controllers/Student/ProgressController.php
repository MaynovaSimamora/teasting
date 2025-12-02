<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Progress;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function show(Content $content)
    {
        $course = $content->course;
        
        // Cek enrollment
        $isEnrolled = auth()->user()->enrollments()
            ->where('course_id', $course->id)
            ->exists();

        if (!$isEnrolled) {
            abort(403);
        }

        $totalContents = $course->contents->count();
        $completedContents = Progress::where('student_id', auth()->id())
            ->whereIn('content_id', $course->contents->pluck('id'))
            ->where('is_completed', true)
            ->count();

        $progress = $totalContents > 0 
            ? round(($completedContents / $totalContents) * 100) 
            : 0;

        $isCompleted = Progress::where('student_id', auth()->id())
            ->where('content_id', $content->id)
            ->where('is_completed', true)
            ->exists();

        $nextContent = $course->contents()
            ->where('order', '>', $content->order)
            ->first();

        return view('student.lesson', compact(
            'content', 
            'course', 
            'progress', 
            'completedContents', 
            'totalContents', 
            'isCompleted',
            'nextContent'
        ));
    }

    public function update(Content $content)
    {
        Progress::updateOrCreate(
            [
                'student_id' => auth()->id(),
                'content_id' => $content->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        return back()->with('success', 'Materi ditandai selesai!');
    }
}
