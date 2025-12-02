<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $popularCourses = Course::with(['teacher', 'category'])
            ->where('is_active', true)
            ->withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->limit(5)
            ->get();

        return view('home', compact('popularCourses'));
    }

    public function courses()
    {
        $courses = Course::with(['teacher', 'category'])
            ->where('is_active', true)
            ->paginate(12);
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load(['teacher', 'category', 'contents']);
        return view('courses.show', compact('course'));
    }
}
