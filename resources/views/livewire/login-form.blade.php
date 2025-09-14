<div class="relative min-h-screen flex items-center justify-center">
    <livewire:motes :count="50" />

    <div class="max-w-md mx-auto bg-gray-900 text-gray-100 shadow-xl rounded-2xl p-6">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold">Welcome Back to <span class="text-5xl">Task Listerr</span></h1>
        </div>

        <form wire:submit.prevent="login" class="space-y-4">
            <x-form.input type="email" label="Email" model="email" placeholder="Enter your email" />
            <x-form.input type="password" label="Password" model="password" placeholder="Enter your password" />

            <div class="flex items-center justify-between mb-4">
                <label class="flex items-center space-x-2 text-sm">
                    <input type="checkbox" wire:model="remember" class="rounded border-gray-700 bg-gray-800 focus:ring-2 focus:ring-blue-500">
                    <span>Remember Me</span>
                </label>
                <a href="#" class="text-blue-400 text-sm hover:underline">Forgot Password?</a>
            </div>

            <x-form.button color="green" type="submit" class="w-full">Login</x-form.button>
        </form>

        <p class="mt-6 text-center text-gray-400 text-sm">
            Don't have an account?
            <a href="{{ route('signup') }}" class="text-blue-400 hover:underline font-medium">Sign up</a>
        </p>
    </div>
</div>
