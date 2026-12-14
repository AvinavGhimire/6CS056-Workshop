@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <p id="student-error" role="alert" style="color: red; display: none;"></p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button type="button" id="student-next">
            Next
        </button>
    </div>
@endsection

@push('scripts')
<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    const studentSearchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentError = document.querySelector('#student-error');

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        const search = studentSearchInput.value.trim();
        const params = new URLSearchParams();
        if (search !== '') {
            params.set('search', search);
        }
        params.set('page', page);

        try {
            studentError.style.display = 'none';
            studentError.textContent = '';

            const response = await fetch(`/students/data?${params.toString()}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Failed to load students (status ${response.status}).`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Error loading students:', error);
            studentError.textContent = 'Unable to load students. Please try again.';
            studentError.style.display = 'block';
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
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

    function updateStudentPagination(currentPage, lastPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
        pageLabel.textContent = `Page ${currentPage}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
</script>
@endpush
