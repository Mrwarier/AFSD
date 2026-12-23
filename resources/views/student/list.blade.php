<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Students</h1>
            <p class="mt-1 text-sm text-slate-600">View and manage student records at a glance.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">+ Add Student</a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="sr-only">Search students by name or email</label>
        <input
            type="search"
            id="student-search"
            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-md"
            placeholder="Search students by name or email..."
            autocomplete="off"
        >
    </div>

    <div id="student-search-error" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" style="display: none;" role="alert"></div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-[52rem] w-full border-collapse text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3">#</th>
                    <th class="whitespace-nowrap px-4 py-3">Name</th>
                    <th class="whitespace-nowrap px-4 py-3">Email</th>
                    <th class="whitespace-nowrap px-4 py-3">Phone</th>
                    <th class="whitespace-nowrap px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body" class="divide-y divide-slate-200 text-slate-700"></tbody>
        </table>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <button type="button" id="student-previous" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            &larr; Previous
        </button>
        <span id="student-page" class="text-sm text-slate-600">Page 1 of 1</span>
        <button type="button" id="student-next" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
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
                    emptyCell.className = 'px-4 py-10 text-center text-slate-500';
                    emptyCell.textContent = 'No students found.';
                    emptyRow.appendChild(emptyCell);
                    tbody.appendChild(emptyRow);
                    return;
                }

                students.forEach((student) => {
                    const row = document.createElement('tr');
                    row.className = 'transition-colors hover:bg-slate-50';

                    const idCell = document.createElement('td');
                    idCell.className = 'whitespace-nowrap px-4 py-3.5';
                    idCell.textContent = String(student.id);
                    row.appendChild(idCell);

                    const nameCell = document.createElement('td');
                    nameCell.className = 'whitespace-nowrap px-4 py-3.5 font-medium text-slate-900';
                    nameCell.textContent = student.name ?? '';
                    row.appendChild(nameCell);

                    const emailCell = document.createElement('td');
                    emailCell.className = 'whitespace-nowrap px-4 py-3.5';
                    emailCell.textContent = student.email ?? '';
                    row.appendChild(emailCell);

                    const phoneCell = document.createElement('td');
                    phoneCell.className = 'whitespace-nowrap px-4 py-3.5';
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
