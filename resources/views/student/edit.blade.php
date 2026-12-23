<x-layouts.app title="Edit Student">

    <div class="mx-auto mb-6 flex max-w-3xl flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Edit Student</h1>
        <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">← Back</a>
    </div>

    <div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Update Student</button>
        </form>
    </div>

</x-layouts.app>
