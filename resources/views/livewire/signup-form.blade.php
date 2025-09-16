<div class="relative min-h-screen flex items-center justify-center ">
    <livewire:motes :count="50" />

    <div class="max-w-lg mx-auto bg-gray-900 text-gray-100 shadow-xl rounded-2xl p-6">
        <div class="mb-8 text-center">
            <h1 class="text-5xl font-bold inline-block">
                <!-- Wrap each letter in a span -->
                <span class="wave">T</span>
                <span class="wave">a</span>
                <span class="wave">s</span>
                <span class="wave">k</span>
                <span class="wave"> </span>
                <span class="wave">L</span>
                <span class="wave">i</span>
                <span class="wave">s</span>
                <span class="wave">t</span>
                <span class="wave">e</span>
                <span class="wave">r</span>
                <span class="wave">r</span>
            </h1>
        </div>
        {{-- Step 1: Account Info --}}
        @if($step === 1)
            <div>
                <x-form.input type="email" label="Email" model="email" placeholder="Enter your email" />
                <x-form.input type="password" label="Password" model="password" placeholder="Enter your password" />
                <x-form.input type="password" label="Confirm Password" model="password_confirmation" placeholder="Confirm your password" />

                <x-form.button wire:click="nextStep" color="pink">Next <i class="fa-solid fa-forward-step"></i></x-form.button>
            </div>
        @endif

        {{-- Step 2: Personal Info --}}
        @if($step === 2)
            <div>
                <x-form.input type="text" label="What is your name?" model="name" placeholder="Enter your name" />

                <div class="flex justify-between gap-3">
                    <x-form.button wire:click="previousStep" color="gray">Back <i class="fa-solid fa-backward-step"></i></x-form.button>
                    <x-form.button wire:click="nextStep" color="pink">Next <i class="fa-solid fa-forward-step"></i></x-form.button>
                </div>
            </div>
        @endif

        {{-- Step 3: Confirmation --}}
        @if($step === 3)
            <div>
                <h2 class="text-lg font-semibold mb-4">Confirm Your Details</h2>
                <ul class="mb-6 text-sm space-y-2">
                    <li><span class="text-gray-400">Email:</span> {{ $email }}</li>
                    <li><span class="text-gray-400">Name:</span> {{ $name }}</li>
                </ul>

                <div class="flex justify-between gap-3">
                    <x-form.button wire:click="previousStep" color="gray">Back <i class="fa-solid fa-backward-step"></i></x-form.button>
                    <x-form.button wire:click="register" color="green">Register <i class="fa-solid fa-forward-step"></i></x-form.button>
                </div>
            </div>
        @endif
        <p class="mt-6 text-center text-gray-400 text-sm">
            Have an account?
            <a href="{{ route('login') }}" class="text-blue-400 hover:underline font-medium">Login</a>
        </p>
    </div>
</div>
