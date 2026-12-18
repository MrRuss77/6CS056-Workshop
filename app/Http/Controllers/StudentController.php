<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController
{
    /**
     * Number of students shown on each page.
     */
    private const PER_PAGE = 10;

    /**
     * Return only the Student page view.
     * The students themselves are loaded with Fetch from data().
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * Return one page of students (optionally filtered by a search term) as JSON.
     *
     * Examples:
     *   GET /students/data?page=1
     *   GET /students/data?search=john&page=2
     */
    public function data(Request $request)
    {
        // Get the search term from the request.
        $search = trim((string) $request->query('search', ''));

        // Get the requested page (never lower than 1).
        $page = max(1, (int) $request->query('page', 1));

        // Create a Student query.
        $query = Student::query();

        // Apply the search condition if a search term exists.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Work out the last page from the total number of matching students.
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        // Do not go past the last page.
        $page = min($page, $lastPage);

        // Apply pagination using take() and skip().
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get();

        // Return the students and pagination information as JSON.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
            'total' => $total,
        ]);
    }
}
