<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">
    {{-- Step Indicators --}}
    <div class="flex justify-between mb-6">
        <div class="{{ $step >= 1 ? 'text-blue-600 font-bold' : 'text-gray-400' }}">1. Account</div>
        <div class="{{ $step >= 2 ? 'text-blue-600 font-bold' : 'text-gray-400' }}">2. Personal</div>
        <div class="{{ $step >= 3 ? 'text-blue-600 font-bold' : 'text-gray-400' }}">3. Confirm</div>
    </div>

    {{-- Step 1: Account Info --}}
    @if($step === 1)
        <div>
            <label class="block mb-2">Email</label>
            <input type="email" wire:model="email" class="w-full border rounded p-2 mb-3">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <label class="block mb-2">Password</label>
            <input type="password" wire:model="password" class="w-full border rounded p-2 mb-3">
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <label class="block mb-2">Confirm Password</label>
            <input type="password" wire:model="password_confirmation" class="w-full border rounded p-2 mb-3">

            <button wire:click="nextStep" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
        </div>
    @endif

    {{-- Step 2: Personal Info --}}
    @if($step === 2)
        <div>
            <label class="block mb-2">Full Name</label>
            <input type="text" wire:model="name" class="w-full border rounded p-2 mb-3">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <label class="block mb-2">Phone (optional)</label>
            <input type="text" wire:model="phone" class="w-full border rounded p-2 mb-3">

            <div class="flex justify-between">
                <button wire:click="previousStep" class="bg-gray-400 text-white px-4 py-2 rounded">Back</button>
                <button wire:click="nextStep" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
            </div>
        </div>
    @endif

    {{-- Step 3: Confirmation --}}
    @if($step === 3)
        <div>
            <h2 class="text-lg font-bold mb-3">Confirm Your Details</h2>
            <ul class="mb-4">
                <li><strong>Email:</strong> {{ $email }}</li>
                <li><strong>Name:</strong> {{ $name }}</li>
                <li><strong>Phone:</strong> {{ $phone ?? 'N/A' }}</li>
            </ul>

            <div class="flex justify-between">
                <button wire:click="previousStep" class="bg-gray-400 text-white px-4 py-2 rounded">Back</button>
                <button wire:click="register" class="bg-green-600 text-white px-4 py-2 rounded">Register</button>
            </div>
        </div>
    @endif
</div>
