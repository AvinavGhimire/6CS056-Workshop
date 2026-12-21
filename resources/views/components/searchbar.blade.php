@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="mb-5">
    <input
        type="search"
        id="{{ $id }}"
        placeholder="{{ $placeholder }}"
        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
    >
</div>
