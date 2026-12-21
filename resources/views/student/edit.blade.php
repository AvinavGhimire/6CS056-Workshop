@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="w-full max-w-2xl mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Student</h1>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Name" :value="$student->name" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input name="email" label="Email" type="email" :value="$student->email" />
                <x-form-input name="phone" label="Phone" :value="$student->phone" />
            </div>

            <x-form-textarea name="address" label="Address" :value="$student->address" />

            <x-form-input
                name="date_of_birth"
                label="Date of Birth"
                type="date"
                :value="$student->date_of_birth?->format('Y-m-d')"
            />

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-4">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Update Student
                </button>
                <a
                    href="{{ route('students.index') }}"
                    class="text-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Back to Students
                </a>
            </div>
        </form>
    </div>
@endsection
