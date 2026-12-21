@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">All Students</h1>
            <p class="text-sm text-slate-500 mt-0.5">Manage and track your students</p>
        </div>
        <a
            href="{{ route('students.create') }}"
            class="text-sm font-medium text-slate-700 hover:text-blue-600 transition"
        >
            + Create Student
        </a>
    </div>

    <x-searchbar id="search" placeholder="Search students..." />

    <div id="resource-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($students as $student)
            <x-student-card :student="$student" />
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <h3 class="text-base font-semibold text-slate-900">No students found</h3>
                <p class="text-sm text-slate-500 mt-1">Create a new student or try a different search term.</p>
            </div>
        @endforelse
    </div>

    <x-modal id="student-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/resource-table.js') }}"></script>
    <script src="{{ asset('js/students.js') }}"></script>
@endpush
