<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Courses</h1>
            <p class="mt-1 text-sm text-slate-600">Browse and manage the courses offered by your institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">+ Add Course</a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="sr-only">Search courses by name</label>
        <input
            type="search"
            id="course-search"
            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-md"
            placeholder="Search courses by name..."
            autocomplete="off"
        >
    </div>

    <div id="course-search-error" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" style="display: none;" role="alert"></div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-[60rem] w-full border-collapse text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3">#</th>
                    <th class="whitespace-nowrap px-4 py-3">Name</th>
                    <th class="whitespace-nowrap px-4 py-3">Duration</th>
                    <th class="whitespace-nowrap px-4 py-3">Fee</th>
                    <th class="whitespace-nowrap px-4 py-3">Difficulty</th>
                    <th class="whitespace-nowrap px-4 py-3">Status</th>
                    @if (auth()->user()?->role === 'admin')
                        <th class="whitespace-nowrap px-4 py-3">Owner</th>
                    @endif
                    <th class="whitespace-nowrap px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results" class="divide-y divide-slate-200 text-slate-700">
                @forelse ($courses as $course)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $course->id }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-900">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $course->duration }} weeks</td>
                        <td class="whitespace-nowrap px-4 py-3.5">£{{ number_format($course->fee, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $course->difficulty }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            @if ($course->is_active)
                                <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800">Active</span>
                            @else
                                <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-800">Inactive</span>
                            @endif
                        </td>
                        @if (auth()->user()?->role === 'admin')
                            <td class="whitespace-nowrap px-4 py-3.5">{{ $course->user?->name ?? '—' }}</td>
                        @endif
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->role === 'admin' ? 8 : 7 }}" class="px-4 py-10 text-center text-slate-500">
                            No courses found. <a href="{{ route('courses.create') }}" class="font-semibold text-blue-700 underline underline-offset-2 hover:text-blue-800">Add the first one.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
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
                row.className = 'transition-colors hover:bg-slate-50';

                const idCell = document.createElement('td');
                idCell.className = 'whitespace-nowrap px-4 py-3.5';
                idCell.textContent = String(course.id);
                row.appendChild(idCell);

                const nameCell = document.createElement('td');
                nameCell.className = 'whitespace-nowrap px-4 py-3.5 font-medium text-slate-900';
                nameCell.textContent = course.name ?? '';
                row.appendChild(nameCell);

                const durationCell = document.createElement('td');
                durationCell.className = 'whitespace-nowrap px-4 py-3.5';
                durationCell.textContent = `${course.duration ?? 0} weeks`;
                row.appendChild(durationCell);

                const feeCell = document.createElement('td');
                feeCell.className = 'whitespace-nowrap px-4 py-3.5';
                const formattedFee = Number(course.fee ?? 0).toLocaleString('en-GB', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
                feeCell.textContent = `£${formattedFee}`;
                row.appendChild(feeCell);

                const difficultyCell = document.createElement('td');
                difficultyCell.className = 'whitespace-nowrap px-4 py-3.5';
                difficultyCell.textContent = course.difficulty ?? '';
                row.appendChild(difficultyCell);

                const statusCell = document.createElement('td');
                statusCell.className = 'whitespace-nowrap px-4 py-3.5';
                const statusBadge = document.createElement('span');
                if (course.is_active) {
                    statusBadge.className = 'inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800';
                    statusBadge.textContent = 'Active';
                } else {
                    statusBadge.className = 'inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-800';
                    statusBadge.textContent = 'Inactive';
                }
                statusCell.appendChild(statusBadge);
                row.appendChild(statusCell);

                if (isCourseAdmin) {
                    const ownerCell = document.createElement('td');
                    ownerCell.className = 'whitespace-nowrap px-4 py-3.5';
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
                        emptyCell.className = 'px-4 py-10 text-center text-slate-500';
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
