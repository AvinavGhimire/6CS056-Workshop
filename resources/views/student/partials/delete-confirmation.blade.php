<form id="delete-confirmation" method="POST" data-mode="delete" class="space-y-4">
    @csrf
    @method('DELETE')
    <p class="text-slate-600">Are you sure you want to delete this student?</p>
    <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
        <div class="text-xs font-medium uppercase tracking-wide text-slate-400">Student</div>
        <div class="text-sm font-semibold text-slate-900 mt-0.5">{{ $student->name }}</div>
    </div>
    <p class="text-xs text-red-600">This action cannot be undone.</p>
    <div class="flex items-center justify-end gap-2 pt-2">
        <button
            type="button"
            data-modal-close
            class="px-4 py-2 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer"
        >
            Cancel
        </button>
        <button
            id="delete-button"
            data-id="{{ $student->id }}"
            type="button"
            onclick="confirmDelete(this)"
            class="px-4 py-2 rounded-md bg-red-600 text-sm font-medium text-white hover:bg-red-700 transition cursor-pointer"
        >
            Yes, Delete
        </button>
    </div>
</form>
