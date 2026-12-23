@props(['name', 'label', 'value' => ''])

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-textarea w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has($name) ? 'is-invalid border-red-500 focus:border-red-500 focus:ring-red-500/30' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500/30' }}"
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <span class="block text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>
