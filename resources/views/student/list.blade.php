@extends('layouts.app')
@section('title', 'Students')

@section('content')
<section>
    <div class="mb-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-blue-700">People and enrolment</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Students</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Find student records and keep contact information current.</p>
        </div>
        <a href="/students/create" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            <span aria-hidden="true" class="text-lg leading-none">+</span>
            Add student
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4 sm:p-5">
            <label for="student-search" class="mb-2 block text-sm font-semibold text-slate-700">Search students</label>
            <div class="relative max-w-xl">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">⌕</span>
                <input type="search" id="student-search" placeholder="Search by name, email, or phone..." autocomplete="off"
                       class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
            </div>
        </div>

        <p id="student-error" role="alert" class="m-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" hidden></p>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">ID</th>
                        <th scope="col" class="px-4 py-3.5">Student</th>
                        <th scope="col" class="px-4 py-3.5">Email</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Phone</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3.5">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-slate-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <p id="student-page" class="order-first text-center text-sm font-medium text-slate-600 sm:order-none sm:text-left">Page 1</p>
            <div class="flex justify-between gap-3 sm:justify-end">
                <button type="button" id="student-previous" disabled
                        class="inline-flex min-h-10 items-center justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-40">Previous</button>
                <button type="button" id="student-next"
                        class="inline-flex min-h-10 items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-40">Next</button>
            </div>
        </div>
    </section>
</section>

<script>
// Pagination state.
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

const studentTableBody = document.querySelector('#student-table-body');
const studentError = document.querySelector('#student-error');

async function loadStudents(page = 1) {
    // Get the current search value.
    const search = document.querySelector('#student-search').value.trim();

    // Build the URL containing search and page.
    const params = new URLSearchParams({ page: page });
    if (search !== '') {
        params.set('search', search);
    }
    const url = `/students/data?${params.toString()}`;

    // Abort the previous request.
    if (studentController) {
        studentController.abort();
    }

    // Create a new AbortController.
    studentController = new AbortController();

    try {
        // Send the Fetch request.
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json' },
            signal: studentController.signal,
        });

        // Check whether the response was successful.
        if (!response.ok) {
            throw new Error(`Server responded with status ${response.status}`);
        }

        // Convert the response to JSON.
        const data = await response.json();

        // Render the students.
        studentTableBody.innerHTML = renderStudents(data);

        // Update the pagination state variables and controls.
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);

        studentError.hidden = true;
    } catch (error) {
        // A cancelled request is expected: a newer request replaced it.
        if (error.name === 'AbortError') {
            return;
        }

        // Handle a genuine request error (network failure or server error).
        console.error('Loading students failed:', error);
        studentError.textContent = 'Could not load students. Please try again.';
        studentError.hidden = false;
    }
}

// Escape text before putting it into HTML (prevents XSS).
function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderStudents(data) {
    let studentTableRows = '';

    if (data.students.length === 0) {
        studentTableRows = `
            <tr>
                <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">No students found.</td>
            </tr>
        `;

        return studentTableRows;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    data.students.forEach(student => {
        studentTableRows += `
            <tr class="transition hover:bg-slate-50">
                <td class="whitespace-nowrap px-4 py-3.5 text-slate-500">${escapeHtml(student.id)}</td>
                <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-slate-900">${escapeHtml(student.name)}</td>
                <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(student.email)}</td>
                <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(student.phone)}</td>
                <td class="whitespace-nowrap px-4 py-3.5">
                    <div class="flex items-center gap-3">
                    <a class="font-semibold text-blue-700 hover:text-blue-900" href="/students/${escapeHtml(student.id)}">View</a>
                    <a class="font-semibold text-slate-600 hover:text-slate-900" href="/students/${escapeHtml(student.id)}/edit">Edit</a>
                    <form action="/students/${escapeHtml(student.id)}" method="POST" onsubmit="return confirm('Delete this student?')">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="font-semibold text-rose-700 hover:text-rose-900">Delete</button>
                    </form>
                    </div>
                </td>
            </tr>
        `;
    });

    return studentTableRows;
}

function updateStudentPagination(currentStudentPage, lastStudentPage) {
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');

    // Disable Previous on the first page.
    previousButton.disabled = currentStudentPage === 1;

    // Disable Next on the last page.
    nextButton.disabled = currentStudentPage === lastStudentPage;

    // Display the current page.
    pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
}

// Load the first page when the page opens.
document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});

// Next button.
document
    .querySelector('#student-next')
    .addEventListener('click', function () {
        // Make sure the current page is not already the last page.
        if (currentStudentPage >= lastStudentPage) {
            return;
        }

        // Load the next page.
        loadStudents(currentStudentPage + 1);
    });

// Previous button.
document
    .querySelector('#student-previous')
    .addEventListener('click', function () {
        // Make sure the current page is not page 1.
        if (currentStudentPage <= 1) {
            return;
        }

        // Load the previous page.
        loadStudents(currentStudentPage - 1);
    });

// Debounced search: always starts from page 1.
document
    .querySelector('#student-search')
    .addEventListener('input', function () {
        // Cancel the previous timeout.
        clearTimeout(studentSearchTimeout);

        // Start a new timeout, then load page 1.
        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 400);
    });
</script>
@endsection
