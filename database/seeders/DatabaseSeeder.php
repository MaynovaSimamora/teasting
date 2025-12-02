<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Content;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@platformkursus.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Teacher
        $teacher = User::create([
            'name' => 'Guru Web Dev',
            'email' => 'teacher@platformkursus.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'is_active' => true,
        ]);

        // Student
        User::create([
            'name' => 'Siswa 1',
            'email' => 'student@platformkursus.com',
            'password' => bcrypt('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        // Categories
        $webdev = Category::create(['name' => 'Web Development', 'description' => 'Pembelajaran web programming']);
        $datascience = Category::create(['name' => 'Data Science', 'description' => 'Analisis data dan ML']);
        Category::create(['name' => 'Mobile App', 'description' => 'Pengembangan aplikasi mobile']);

        // Course
        $course = Course::create([
            'name' => 'Laravel Complete Course',
            'description' => 'Belajar Laravel dari nol hingga expert dengan project real',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'teacher_id' => $teacher->id,
            'category_id' => $webdev->id,
            'is_active' => true,
        ]);

        Course::create([
            'name' => 'Laravel API & SPA',
            'description' => 'Belajar membuat REST API dengan Laravel dan konsumsi di SPA.',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addMonths(2),
            'teacher_id' => $teacher->id,
            'category_id' => $webdev->id,
            'is_active' => true,
        ]);

        Course::create([
            'name' => 'Dasar Data Science',
            'description' => 'Pengenalan data science dengan Python dan dasar machine learning.',
            'start_date' => now()->addWeek(),
            'end_date' => now()->addMonths(2),
            'teacher_id' => $teacher->id,
            'category_id' => $datascience->id,
            'is_active' => true,
        ]);

        Course::create([
            'name' => 'Pemrograman Web Modern',
            'description' => 'HTML, CSS, dan JavaScript modern untuk pemula.',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addMonths(1),
            'teacher_id' => $teacher->id,
            'category_id' => $webdev->id,
            'is_active' => true,
        ]);


        // Contents
        Content::create([
            'course_id' => $course->id,
            'title' => 'Pengenalan Laravel',
            'body' => '<h2>Apa itu Laravel?</h2><p>Laravel adalah framework PHP yang powerful untuk membangun aplikasi web modern.</p>',
            'order' => 0,
        ]);

        Content::create([
            'course_id' => $course->id,
            'title' => 'Routing dan Controller',
            'body' => '<h2>Routing</h2><p>Routing adalah cara Laravel mengarahkan URL ke controller tertentu.</p>',
            'order' => 1,
        ]);

        Content::create([
            'course_id' => $course->id,
            'title' => 'Database dan Eloquent ORM',
            'body' => '<h2>Eloquent ORM</h2><p>Eloquent memudahkan interaksi dengan database menggunakan sintaks yang elegan.</p>',
            'order' => 2,
        ]);
    }
}
