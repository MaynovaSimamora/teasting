<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Content;
use App\Models\Progress;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $enrolledCourses = auth()->user()->enrollments()
            ->with(['course.teacher', 'course.category'])
            ->get()
            ->map(function($enrollment) {
                $course = $enrollment->course;
                $totalContents = $course->contents->count();
                $completedContents = Progress::where('student_id', auth()->id())
                    ->whereIn('content_id', $course->contents->pluck('id'))
                    ->where('is_completed', true)
                    ->count();
                
                $course->progress_percentage = $totalContents > 0 
                    ? round(($completedContents / $totalContents) * 100) 
                    : 0;
                
                return $course;
            });

        return view('student.courses.index', compact('enrolledCourses'));
    }

    public function enroll(Course $course)
    {
        if (!$course->is_active) {
            return back()->with('error', 'Kursus tidak tersedia');
        }

        $exists = Enrollment::where('student_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Kamu sudah terdaftar di kursus ini');
        }

        Enrollment::create([
            'student_id' => auth()->id(),
            'course_id' => $course->id,
        ]);

        return redirect()->route('student.courses')
            ->with('success', 'Berhasil mendaftar ke kursus!');
    }

    public function show(Course $course)
    {
        $isEnrolled = Enrollment::where('student_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();

        if (!$isEnrolled) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Kamu harus mendaftar dulu');
        }

        $course->load(['contents', 'teacher']);
        
        $progressData = Progress::where('student_id', auth()->id())
            ->whereIn('content_id', $course->contents->pluck('id'))
            ->pluck('is_completed', 'content_id');

        return view('student.courses.show', compact('course', 'progressData'));
    }
}
