<aside class="w-full md:w-64 md:shrink-0 bg-slate-900 text-slate-100 flex flex-col">
    <div class="px-6 py-5 border-b border-slate-800">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white">
            Training Institute
        </a>
    </div>

    <nav class="px-4 py-4 space-y-1 flex-1">
        @guest
            <a
                href="{{ route('login') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                Login
            </a>
            <a
                href="{{ route('register') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                Register
            </a>
        @endguest

        @auth
            <a
                href="{{ route('courses.index') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.index') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                Courses
            </a>
            <a
                href="{{ route('courses.create') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.create') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                Create Course
            </a>
            <a
                href="{{ route('students.index') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.index') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                Students
            </a>
            <a
                href="{{ route('students.create') }}"
                class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.create') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                Create Student
            </a>
        @endauth
    </nav>

    @auth
        <div class="border-t border-slate-800 px-6 py-5 mt-auto">
            <p class="text-xs text-slate-400">Logged in as</p>
            <p class="text-sm font-semibold text-white mt-0.5">
                {{ auth()->user()->name }}
                <span class="text-xs font-normal text-slate-400">({{ auth()->user()->role }})</span>
            </p>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Log Out
                </button>
            </form>
        </div>
    @endauth
</aside>
