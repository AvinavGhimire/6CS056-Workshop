@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="w-full max-w-3xl mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">ID</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $student->id }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Name</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Email</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $student->phone }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of Birth</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $student->date_of_birth?->format('d M Y') ?? 'Not set' }}</p>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Age</p>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $student->age ?? 'Not available' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</p>
                <p class="text-base text-gray-900 mt-1">{{ $student->address ?: 'No address provided.' }}</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mt-6 pt-4 border-t border-gray-200">
            <a
                href="{{ route('students.edit', $student) }}"
                class="text-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition"
            >
                Edit Student
            </a>
            <a
                href="{{ route('students.index') }}"
                class="text-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
            >
                Back to Students
            </a>
        </div>
    </div>
@endsection
