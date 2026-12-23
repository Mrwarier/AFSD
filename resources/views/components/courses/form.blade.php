@props(['course'])

{{-- Name --}}
<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name ?? ''"
    placeholder="e.g. Web Development Fundamentals"
    required
/>

{{-- Description --}}
<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description ?? ''"
    placeholder="Brief overview of the course..."
/>

{{-- Duration --}}
<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="$course->duration ?? ''"
    min="1"
    placeholder="e.g. 12"
    required
/>

{{-- Fee --}}
<x-form-input
    name="fee"
    label="Fee (£)"
    type="number"
    :value="$course->fee ?? ''"
    min="0"
    step="0.01"
    placeholder="e.g. 499.99"
    required
/>

{{-- Difficulty --}}
<div class="space-y-1.5">
    <label for="difficulty" class="block text-sm font-medium text-slate-700">Difficulty</label>
    <select
        id="difficulty"
        name="difficulty"
        class="form-select w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('difficulty') ? 'is-invalid border-red-500 focus:border-red-500 focus:ring-red-500/30' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500/30' }}"
        required
    >
        <option value="">-- Select difficulty --</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <span class="block text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>

{{-- Active status: hidden 0 + checkbox pattern so unchecked still posts false --}}
<input type="hidden" name="is_active" value="0">
<div class="flex items-center gap-2">
    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
        @checked((bool) old('is_active', $course->is_active ?? true))
    >
    <label for="is_active" class="text-sm font-medium text-slate-700">Active (visible to students)</label>
</div>
@error('is_active')
    <span class="block text-sm text-red-600">{{ $message }}</span>
@enderror
