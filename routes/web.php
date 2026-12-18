<?php

use App\Models\Course;
use App\Models\Student;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

// Redirect homepage
Route::get('/', function () {
    return redirect('/students');
});


/* =====================================
   GUEST ROUTES
===================================== */

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


/* =====================================
   AUTHENTICATED ROUTES
===================================== */

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /* =====================================
       STUDENT ROUTES
       Students are shared by all users
    ===================================== */

    // Display the Student page (students are loaded with Fetch)
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    // Student data for search + pagination (JSON).
    // Must be defined before /students/{id} so "data" is not treated as an id.
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');


    // Show create student form
    Route::get('/students/create', function () {

        return view('student.create');

    })->name('students.create');


    // Store student
    Route::post('/students', function (Request $request) {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student = Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");

    })->name('students.store');


    // Show student details
    Route::get('/students/{id}', function ($id) {

        $student = Student::findOrFail($id);

        return view('student.detail', [
            'student' => $student
        ]);

    })->name('students.show');


    // Show edit student form
    Route::get('/students/{id}/edit', function ($id) {

        $student = Student::findOrFail($id);

        return view('student.edit', [
            'student' => $student
        ]);

    })->name('students.edit');


    // Update student
    Route::put('/students/{id}', function (Request $request, $id) {

        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student->id)
            ],

            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect('/students/' . $student->id)
            ->with('success', 'Student updated successfully!');

    })->name('students.update');


    // Delete student
    Route::delete('/students/{id}', function ($id) {

        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');

    })->name('students.destroy');


    /* =====================================
       COURSE ROUTES
       Users see their own courses.
       Admins see all courses.
    ===================================== */

    // Display courses
    Route::get('/courses', function () {

        $user = request()->user();

        $courses = $user->role === 'admin'
            ? Course::all()
            : $user->courses()->get();

        return view('course.list', [
            'courses' => $courses
        ]);

    })->name('courses.index');


    // Search courses (JSON).
    // Must be defined before /courses/{id} so "search" is not treated as an id.
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');


    // Show create course form
    Route::get('/courses/create', function () {

        return view('course.create');

    })->name('courses.create');


    // Store course under logged-in user
    Route::post('/courses', function (Request $request) {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|integer|min:1|max:520',
            'fee' => 'required|numeric|min:0|max:999999.99',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard'])
            ],
            'is_active' => 'required|boolean',
        ]);

        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");

    })->name('courses.store');


    // Show course details
    Route::get('/courses/{id}', function ($id) {

        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course
        ]);

    })->name('courses.show');


    // Show edit course form
    Route::get('/courses/{id}/edit', function ($id) {

        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course
        ]);

    })->name('courses.edit');


    // Update course
    Route::put('/courses/{id}', function (Request $request, $id) {

        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|integer|min:1|max:520',
            'fee' => 'required|numeric|min:0|max:999999.99',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard'])
            ],
            'is_active' => 'required|boolean',
        ]);

        $course->update($validated);

        return redirect('/courses/' . $course->id)
            ->with('success', 'Course updated successfully!');

    })->name('courses.update');


    // Delete course
    Route::delete('/courses/{id}', function ($id) {

        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');

    })->name('courses.destroy');

});
