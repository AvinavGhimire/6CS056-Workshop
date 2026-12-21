@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="w-full max-w-3xl mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <span class="inline-flex items-center self-start rounded-full px-3 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">ID</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $course->id }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Name</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $course->name }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Duration</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $course->duration }} weeks</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Fee</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ number_format($course->fee, 2) }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Difficulty</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $course->difficulty }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Active</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $course->is_active ? 'Yes' : 'No' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Description</p>
                <p class="text-base text-gray-900 mt-1">{{ $course->description ?: 'No description provided.' }}</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mt-6 pt-4 border-t border-gray-200">
            <a
                href="{{ route('courses.edit', $course) }}"
                class="text-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition"
            >
                Edit Course
            </a>
            <a
                href="{{ route('courses.index') }}"
                class="text-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
            >
                Back to Courses
            </a>
        </div>
    </div>
@endsection
