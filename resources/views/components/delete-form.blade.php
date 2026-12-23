@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-flex">
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
        onclick="return confirm('Are you sure you want to delete this record?')"
    >
        Delete
    </button>
</form>
