@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">All Courses</h1>
            <p class="text-sm text-slate-500 mt-0.5">Manage and track your courses</p>
        </div>
        <a
            href="{{ route('courses.create') }}"
            class="text-sm font-medium text-slate-700 hover:text-blue-600 transition"
        >
            + Create Course
        </a>
    </div>

    <x-searchbar id="search" placeholder="Search courses..." />

    <div id="resource-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($courses as $course)
            <x-course-card :course="$course" />
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <h3 class="text-base font-semibold text-slate-900">No courses found</h3>
                <p class="text-sm text-slate-500 mt-1">Create a new course or try a different search term.</p>
            </div>
        @endforelse
    </div>

    <x-modal id="course-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/resource-table.js') }}"></script>
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush
