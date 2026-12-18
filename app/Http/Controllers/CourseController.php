<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController
{
    /**
     * Search courses by name and return the matches as JSON.
     *
     * Example: GET /courses/search?search=laravel
     */
    public function search(Request $request)
    {
        // Extract the search parameter.
        $search = trim((string) $request->query('search', ''));

        // Build the course query.
        // Normal users only search their own courses.
        // Admin users can search all courses.
        $user = $request->user();

        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // Search for courses whose name contains the supplied search term.
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Return the matching courses as JSON.
        return response()->json(
            $query->latest()->get()
        );
    }
}
