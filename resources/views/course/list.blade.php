@extends('layouts.app')
@section('title', 'Courses')

@section('content')
<h1>Courses</h1>

<a href="/courses/create">Create Course</a>
<br><br>

<div class="form-group">
    <label for="course-search">Search Courses</label>
    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        autocomplete="off"
    >
</div>

<p id="course-search-error" style="color:red" hidden></p>
<br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Duration</th><th>Fee</th>
            <th>Difficulty</th><th>Active</th><th>Actions</th>
        </tr>
    </thead>
    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }} weeks</td>
                <td>{{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="/courses/{{ $course->id }}">View</a>
                    <a href="/courses/{{ $course->id }}/edit">Edit</a>
                    <form action="/courses/{{ $course->id }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Delete this course?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No courses found.</td></tr>
        @endforelse
    </tbody>
</table>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const courseSearchError = document.querySelector('#course-search-error');

// Used to cancel the previous request when a new search starts.
let courseController = null;

async function searchCourses(search) {
    // Abort the previous request (if it is still running).
    if (courseController) {
        courseController.abort();
    }
    courseController = new AbortController();

    // Build URLSearchParams with the search term.
    const params = new URLSearchParams({ search: search });

    try {
        // Send a fetch request to the /courses/search route.
        const response = await fetch(`/courses/search?${params.toString()}`, {
            headers: { 'Accept': 'application/json' },
            signal: courseController.signal,
        });

        // Handle server error responses (401, 403, 500, ...).
        if (!response.ok) {
            throw new Error(`Server responded with status ${response.status}`);
        }

        const courses = await response.json();

        // Update the table with the returned data.
        if (courses.length === 0) {
            courseResults.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
        } else {
            courseResults.innerHTML = courses.map(buildTableRow).join('');
        }

        courseSearchError.hidden = true;
    } catch (error) {
        // An aborted request is expected: a newer search replaced it.
        if (error.name === 'AbortError') {
            return;
        }

        // Network failure or server error.
        console.error('Course search failed:', error);
        courseSearchError.textContent = 'Could not load courses. Please try again.';
        courseSearchError.hidden = false;
    }
}

// Debounced search: only send the request once the user stops typing.
let searchTimeout;
searchInput.addEventListener('input', function () {
    // Clear a previous timeout.
    clearTimeout(searchTimeout);

    // Create a new timeout.
    const value = this.value;
    searchTimeout = setTimeout(() => {
        searchCourses(value);
    }, 400);
});

// Escape text before putting it into HTML (prevents XSS).
function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    return `
        <tr>
            <td>${escapeHtml(course.id)}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${escapeHtml(course.duration)} weeks</td>
            <td>${Number(course.fee).toFixed(2)}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>${course.is_active ? 'Yes' : 'No'}</td>
            <td>
                <a href="/courses/${escapeHtml(course.id)}">View</a>
                <a href="/courses/${escapeHtml(course.id)}/edit">Edit</a>
                <form action="/courses/${escapeHtml(course.id)}" method="POST" style="display:inline"
                      onsubmit="return confirm('Delete this course?')">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    `;
}
</script>
@endsection
