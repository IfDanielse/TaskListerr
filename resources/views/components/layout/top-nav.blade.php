<nav class="px-4 py-2 flex justify-between items-center">
    <!-- Left: Project Switcher / Logo -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-200">Task Listerr</a>

        <!-- Project Switcher (optional dropdown) -->
        {{-- <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="text-gray-600 hover:text-gray-800">
                Switch Project
            </button>
            <div x-show="open" @click.away="open = false"
                 class="absolute mt-2 bg-white shadow-lg rounded-lg w-40">
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Project A</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Project B</a>
            </div>
        </div> --}}
    </div>

    <!-- Right: Notifications + Profile -->
    <div class="flex items-center space-x-4">
        <!-- Notifications -->
        <button class="relative text-gray-100 hover:text-gray-200">
            🔔
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1">3</span>
        </button>

        <!-- User Profile Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center space-x-2 text-gray-200">
                <span>{{ Auth::user()->name }}</span>
            </button>
            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg">
                <a href="" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
