@props(['id' => 'app-modal'])

<div id="{{ $id }}" class="modal" role="dialog" aria-modal="true">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md p-6">
        <div class="modal-header flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
            <h2 class="text-lg font-semibold text-slate-900">Confirm</h2>
            <button
                type="button"
                class="modal-close text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer"
                aria-label="Close"
            >&times;</button>
        </div>
        <div class="modal-body text-sm text-slate-700"></div>
    </div>
</div>
