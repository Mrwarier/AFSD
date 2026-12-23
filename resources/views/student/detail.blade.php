<x-layouts.app title="{{ $student->name }}">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="break-words text-3xl font-semibold tracking-tight text-slate-900">{{ $student->name }}</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Edit</a>
            <x-delete-form :action="route('students.destroy', $student)" />
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">← Back</a>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <ul class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">ID</strong>
                <span class="text-lg font-medium text-slate-900">{{ $student->id }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</strong>
                <span class="break-words text-lg font-medium text-slate-900">{{ $student->name }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</strong>
                <span class="break-all text-lg font-medium text-slate-900">{{ $student->email }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</strong>
                <span class="text-lg font-medium text-slate-900">{{ $student->phone ?? '—' }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date of Birth</strong>
                <span class="text-lg font-medium text-slate-900">
                    {{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : '—' }}
                @if ($student->age !== null)
                    <span class="text-sm font-normal text-slate-500">({{ $student->age }} years old)</span>
                @endif
                </span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Address</strong>
                <span class="break-words text-lg font-medium text-slate-900">{{ $student->address ?? '—' }}</span>
            </li>
            <li class="flex min-w-0 flex-col gap-1">
                <strong class="text-xs font-semibold uppercase tracking-wide text-slate-500">Registered</strong>
                <span class="text-lg font-medium text-slate-900">{{ $student->created_at->format('d M Y') }}</span>
            </li>
        </ul>
    </div>

</x-layouts.app>
