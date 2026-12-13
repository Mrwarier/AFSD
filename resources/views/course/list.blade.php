<x-layouts.app title="Courses">

    <div class="page-header">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-success">+ Add Course</a>
    </div>

    <div class="search-container">
        <label for="course-search" class="sr-only">Search courses by name</label>
        <input
            type="search"
            id="course-search"
            class="search-input"
            placeholder="Search courses by name..."
            autocomplete="off"
        >
    </div>

    <div id="course-search-error" class="alert alert-danger" style="display: none;" role="alert"></div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    @if (auth()->user()?->role === 'admin')
                        <th>Owner</th>
                    @endif
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>£{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            @if ($course->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        @if (auth()->user()?->role === 'admin')
                            <td>{{ $course->user?->name ?? '—' }}</td>
                        @endif
                        <td style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-primary btn-sm">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->role === 'admin' ? 8 : 7 }}" class="empty-state">
                            No courses found. <a href="{{ route('courses.create') }}">Add the first one.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @push('scripts')
        <script>
            let searchTimeout = null;
            let courseController = null;

            const courseSearchUrl = @json(route('courses.search'));
            const coursesBaseUrl = @json(url('/courses'));
            const isCourseAdmin = @json(auth()->user()?->role === 'admin');
            const courseCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
            const courseColumnCount = isCourseAdmin ? 8 : 7;

            function buildTableRow(course) {
                const row = document.createElement('tr');

                const idCell = document.createElement('td');
                idCell.textContent = String(course.id);
                row.appendChild(idCell);

                const nameCell = document.createElement('td');
                nameCell.textContent = course.name ?? '';
                row.appendChild(nameCell);

                const durationCell = document.createElement('td');
                durationCell.textContent = `${course.duration ?? 0} weeks`;
                row.appendChild(durationCell);

                const feeCell = document.createElement('td');
                const formattedFee = Number(course.fee ?? 0).toLocaleString('en-GB', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
                feeCell.textContent = `£${formattedFee}`;
                row.appendChild(feeCell);

                const difficultyCell = document.createElement('td');
                difficultyCell.textContent = course.difficulty ?? '';
                row.appendChild(difficultyCell);

                const statusCell = document.createElement('td');
                const statusBadge = document.createElement('span');
                if (course.is_active) {
                    statusBadge.className = 'badge badge-success';
                    statusBadge.textContent = 'Active';
                } else {
                    statusBadge.className = 'badge badge-danger';
                    statusBadge.textContent = 'Inactive';
                }
                statusCell.appendChild(statusBadge);
                row.appendChild(statusCell);

                if (isCourseAdmin) {
                    const ownerCell = document.createElement('td');
                    ownerCell.textContent = course.user?.name ?? '—';
                    row.appendChild(ownerCell);
                }

                row.appendChild(window.TimsList.buildActionsCell(coursesBaseUrl, course.id, courseCsrfToken));

                return row;
            }

            async function searchCourses(search) {
                const resultsBody = document.getElementById('course-results');
                const errorBanner = document.getElementById('course-search-error');

                if (!resultsBody) {
                    return;
                }

                if (courseController) {
                    courseController.abort();
                }

                courseController = new AbortController();
                const activeController = courseController;

                const params = new URLSearchParams();
                params.set('search', search);

                try {
                    const response = await fetch(`${courseSearchUrl}?${params.toString()}`, {
                        signal: activeController.signal,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Failed to search courses (HTTP ${response.status}).`);
                    }

                    const courses = await response.json();

                    if (activeController.signal.aborted || activeController !== courseController) {
                        return;
                    }

                    window.TimsList.setError(errorBanner, '');
                    resultsBody.innerHTML = '';

                    if (!Array.isArray(courses) || courses.length === 0) {
                        const emptyRow = document.createElement('tr');
                        const emptyCell = document.createElement('td');
                        emptyCell.colSpan = courseColumnCount;
                        emptyCell.className = 'empty-state';
                        emptyCell.textContent = 'No courses found.';
                        emptyRow.appendChild(emptyCell);
                        resultsBody.appendChild(emptyRow);
                        return;
                    }

                    courses.forEach((course) => {
                        resultsBody.appendChild(buildTableRow(course));
                    });
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    window.TimsList.setError(errorBanner, 'Unable to load courses right now. Please try again.');
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                const searchInput = document.getElementById('course-search');
                if (searchInput) {
                    searchInput.addEventListener('input', () => {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(() => {
                            searchCourses(searchInput.value.trim());
                        }, 300);
                    });
                }
            });
        </script>
    @endpush

</x-layouts.app>
