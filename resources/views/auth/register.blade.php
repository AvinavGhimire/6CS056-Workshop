@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="w-full max-w-md mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-6 mt-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Register</h1>

        @include('partials.errors')

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="name" label="Name" required />

            <x-form-input name="email" label="Email" type="email" required />

            <x-form-input name="password" label="Password" type="password" required />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

            <button
                type="submit"
                class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
            >
                Register
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login here</a>
        </p>
    </div>
@endsection
