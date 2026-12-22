@extends('layouts.app')
@section('title', 'Courses')

@section('content')
<section>
    <div class="mb-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-blue-700">Learning catalogue</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Courses</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Browse your training courses and keep their details up to date.</p>
        </div>
        <a href="/courses/create" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            <span aria-hidden="true" class="text-lg leading-none">+</span>
            Add course
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4 sm:p-5">
            <label for="course-search" class="mb-2 block text-sm font-semibold text-slate-700">Search courses</label>
            <div class="relative max-w-xl">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">⌕</span>
                <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
                       class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
            </div>
        </div>

        <p id="course-search-error" role="alert" class="m-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" hidden></p>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">ID</th>
                        <th scope="col" class="px-4 py-3.5">Course</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Duration</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Fee</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Difficulty</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Status</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-slate-100">
                    @forelse($courses as $course)
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-500">{{ $course->id }}</td>
                            <td class="min-w-48 px-4 py-3.5">
                                <span class="font-semibold text-slate-900">{{ $course->name }}</span>
                                @if($course->description)
                                    <span class="mt-0.5 block max-w-sm truncate text-xs text-slate-500">{{ $course->description }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-800">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <a class="font-semibold text-blue-700 hover:text-blue-900" href="/courses/{{ $course->id }}">View</a>
                                    <a class="font-semibold text-slate-600 hover:text-slate-900" href="/courses/{{ $course->id }}/edit">Edit</a>
                                    <form action="/courses/{{ $course->id }}" method="POST" onsubmit="return confirm('Delete this course?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-rose-700 hover:text-rose-900">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>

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
            courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">No courses found.</td></tr>';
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
        <tr class="transition hover:bg-slate-50">
            <td class="whitespace-nowrap px-4 py-3.5 text-slate-500">${escapeHtml(course.id)}</td>
            <td class="px-4 py-3.5 font-semibold text-slate-900">${escapeHtml(course.name)}</td>
            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(course.duration)} weeks</td>
            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-800">Rs. ${Number(course.fee).toFixed(2)}</td>
            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(course.difficulty)}</td>
            <td class="whitespace-nowrap px-4 py-3.5"><span class="rounded-full px-2.5 py-1 text-xs font-semibold ${course.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'}">${course.is_active ? 'Active' : 'Inactive'}</span></td>
            <td class="whitespace-nowrap px-4 py-3.5">
                <div class="flex items-center gap-3">
                <a class="font-semibold text-blue-700 hover:text-blue-900" href="/courses/${escapeHtml(course.id)}">View</a>
                <a class="font-semibold text-slate-600 hover:text-slate-900" href="/courses/${escapeHtml(course.id)}/edit">Edit</a>
                <form action="/courses/${escapeHtml(course.id)}" method="POST" onsubmit="return confirm('Delete this course?')">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="font-semibold text-rose-700 hover:text-rose-900">Delete</button>
                </form>
                </div>
            </td>
        </tr>
    `;
}
</script>
@endsection
