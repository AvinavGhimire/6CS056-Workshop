@props(['course'])

@php
    $badgeClasses = match (strtolower((string) $course->difficulty)) {
        'easy' => 'bg-emerald-100 text-emerald-700',
        'medium' => 'bg-amber-100 text-amber-700',
        'hard' => 'bg-red-100 text-red-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<div class="resource-card bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
    <div>
        <div class="flex items-start justify-between gap-2">
            <h3 class="text-base font-semibold text-slate-900">{{ $course->name }}</h3>
            <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium {{ $course->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <p class="text-sm text-slate-500 mt-1 line-clamp-2">
            {{ $course->description ?: 'No description provided.' }}
        </p>

        <div class="flex items-center justify-between mt-4 text-xs">
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-medium {{ $badgeClasses }}">
                {{ $course->difficulty }}
            </span>
            <span class="text-slate-600 font-medium">
                {{ $course->duration }} wks &bull; Rs. {{ number_format($course->fee, 2) }}
            </span>
        </div>
    </div>

    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-100">
        <div class="flex items-center gap-2">
            <a
                href="{{ route('courses.show', $course) }}"
                class="px-3 py-1.5 rounded-md border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition"
            >
                View
            </a>
            <a
                href="{{ route('courses.edit', $course) }}"
                class="px-3 py-1.5 rounded-md bg-blue-600 text-xs font-medium text-white hover:bg-blue-700 transition"
            >
                Edit
            </a>
        </div>

        <button
            type="button"
            data-id="{{ $course->id }}"
            onclick="openDeleteModal(this)"
            class="px-3 py-1.5 rounded-md border border-red-200 bg-red-50 text-xs font-medium text-red-600 hover:bg-red-100 transition cursor-pointer"
        >
            Delete
        </button>
    </div>
</div>
