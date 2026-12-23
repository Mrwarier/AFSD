<x-layouts.app title="{{ $course->name }}">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="break-words text-3xl font-semibold tracking-tight text-slate-900">{{ $course->name }}</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Edit</a>
            <x-delete-form :action="route('courses.destroy', $course)" />
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">← Back</a>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <ul class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">ID</strong>
                <span class="text-lg font-medium text-slate-900">{{ $course->id }}</span>
            </li>
            @if ($course->user)
                <li class="flex min-w-0 flex-col gap-1">
                    <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Owner</strong>
                    <span class="text-lg font-medium text-slate-900">{{ $course->user->name }}</span>
                </li>
            @endif
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</strong>
                <span class="break-words text-lg font-medium text-slate-900">{{ $course->name }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</strong>
                <span class="break-words text-lg font-medium text-slate-900">{{ $course->description ?? '—' }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</strong>
                <span class="text-lg font-medium text-slate-900">{{ $course->duration }} weeks</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fee</strong>
                <span class="text-lg font-medium text-slate-900">£{{ number_format($course->fee, 2) }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Difficulty</strong>
                <span class="text-lg font-medium text-slate-900">{{ $course->difficulty }}</span>
            </li>
            <li>
                <strong class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</strong>
                @if ($course->is_active)
                    <span class="mt-1 inline-flex w-fit rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800">Active</span>
                @else
                    <span class="mt-1 inline-flex w-fit rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-800">Inactive</span>
                @endif
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Created</strong>
                <span class="text-lg font-medium text-slate-900">{{ $course->created_at->format('d M Y') }}</span>
            </li>
        </ul>
    </div>

</x-layouts.app>
