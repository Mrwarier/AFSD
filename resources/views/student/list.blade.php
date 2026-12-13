<x-layouts.app title="Students">

    <div class="page-header">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-success">+ Add Student</a>
    </div>

    <div class="search-container">
        <label for="student-search" class="sr-only">Search students by name or email</label>
        <input
            type="search"
            id="student-search"
            class="search-input"
            placeholder="Search students by name or email..."
            autocomplete="off"
        >
    </div>

    <div id="student-search-error" class="alert alert-danger" style="display: none;" role="alert"></div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>

    <div class="pagination-controls">
        <button type="button" id="student-previous" class="btn btn-secondary btn-sm" disabled>
            &larr; Previous
        </button>
        <span id="student-page" class="pagination-status">Page 1 of 1</span>
        <button type="button" id="student-next" class="btn btn-secondary btn-sm" disabled>
            Next &rarr;
        </button>
    </div>

    @push('scripts')
        <script>
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let studentSearchTimeout = null;

            const studentDataUrl = @json(route('students.data'));
            const studentsBaseUrl = @json(url('/students'));
            const studentCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

            function renderStudents(data) {
                const tbody = document.getElementById('student-table-body');
                if (!tbody) {
                    return;
                }

                tbody.innerHTML = '';

                const students = Array.isArray(data?.students) ? data.students : [];

                if (students.length === 0) {
                    const emptyRow = document.createElement('tr');
                    const emptyCell = document.createElement('td');
                    emptyCell.colSpan = 5;
                    emptyCell.className = 'empty-state';
                    emptyCell.textContent = 'No students found.';
                    emptyRow.appendChild(emptyCell);
                    tbody.appendChild(emptyRow);
                    return;
                }

                students.forEach((student) => {
                    const row = document.createElement('tr');

                    const idCell = document.createElement('td');
                    idCell.textContent = String(student.id);
                    row.appendChild(idCell);

                    const nameCell = document.createElement('td');
                    nameCell.textContent = student.name ?? '';
                    row.appendChild(nameCell);

                    const emailCell = document.createElement('td');
                    emailCell.textContent = student.email ?? '';
                    row.appendChild(emailCell);

                    const phoneCell = document.createElement('td');
                    phoneCell.textContent = student.phone || '—';
                    row.appendChild(phoneCell);

                    row.appendChild(window.TimsList.buildActionsCell(studentsBaseUrl, student.id, studentCsrfToken));

                    tbody.appendChild(row);
                });
            }

            function updateStudentPagination(currentStudentPage, lastStudentPage) {
                const prevButton = document.getElementById('student-previous');
                const nextButton = document.getElementById('student-next');
                const pageIndicator = document.getElementById('student-page');

                if (prevButton) {
                    prevButton.disabled = currentStudentPage <= 1;
                }

                if (nextButton) {
                    nextButton.disabled = currentStudentPage >= lastStudentPage;
                }

                if (pageIndicator) {
                    pageIndicator.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
                }
            }

            async function loadStudents(page = 1) {
                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();
                const activeController = studentController;

                const searchInput = document.getElementById('student-search');
                const errorBanner = document.getElementById('student-search-error');
                const search = searchInput ? searchInput.value.trim() : '';

                const params = new URLSearchParams();
                params.set('page', String(page));
                if (search !== '') {
                    params.set('search', search);
                }

                try {
                    const response = await fetch(`${studentDataUrl}?${params.toString()}`, {
                        signal: activeController.signal,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Failed to load students (HTTP ${response.status}).`);
                    }

                    const data = await response.json();

                    if (activeController.signal.aborted || activeController !== studentController) {
                        return;
                    }

                    window.TimsList.setError(errorBanner, '');
                    currentStudentPage = Number(data.current_page) || 1;
                    lastStudentPage = Math.max(1, Number(data.last_page) || 1);

                    renderStudents(data);
                    updateStudentPagination(currentStudentPage, lastStudentPage);
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    window.TimsList.setError(errorBanner, 'Unable to load students right now. Please try again.');
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                const searchInput = document.getElementById('student-search');
                const prevButton = document.getElementById('student-previous');
                const nextButton = document.getElementById('student-next');

                if (nextButton) {
                    nextButton.addEventListener('click', () => {
                        if (currentStudentPage < lastStudentPage) {
                            loadStudents(currentStudentPage + 1);
                        }
                    });
                }

                if (prevButton) {
                    prevButton.addEventListener('click', () => {
                        if (currentStudentPage > 1) {
                            loadStudents(currentStudentPage - 1);
                        }
                    });
                }

                if (searchInput) {
                    searchInput.addEventListener('input', () => {
                        clearTimeout(studentSearchTimeout);
                        studentSearchTimeout = setTimeout(() => {
                            loadStudents(1);
                        }, 300);
                    });
                }

                loadStudents(1);
            });
        </script>
    @endpush

</x-layouts.app>
