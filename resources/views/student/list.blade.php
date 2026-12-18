@extends('layouts.app')
@section('title', 'Students')

@section('content')
<h1>Students</h1>

<a href="/students/create">Create Student</a>
<br><br>

<div class="form-group">
    <label for="student-search">Search Students</label>
    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
        autocomplete="off"
    >
</div>

<p id="student-error" style="color:red" hidden></p>
<br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
        </tr>
    </thead>
    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>
</table>

<br>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" id="student-next">Next</button>
</div>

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
                <td colspan="5">No students found.</td>
            </tr>
        `;

        return studentTableRows;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    data.students.forEach(student => {
        studentTableRows += `
            <tr>
                <td>${escapeHtml(student.id)}</td>
                <td>${escapeHtml(student.name)}</td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td>
                    <a href="/students/${escapeHtml(student.id)}">View</a>
                    <a href="/students/${escapeHtml(student.id)}/edit">Edit</a>
                    <form action="/students/${escapeHtml(student.id)}" method="POST" style="display:inline"
                          onsubmit="return confirm('Delete this student?')">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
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
