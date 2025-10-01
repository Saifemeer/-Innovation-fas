<x-guest-layout>
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Create an account</h2>

    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border p-2 rounded" />
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border p-2 rounded" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Password</label>
            <input type="password" name="password" required autocomplete="new-password" class="w-full border p-2 rounded" />
        </div>

        <!-- Confirm -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="w-full border p-2 rounded" />
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="px-4 py-2 bg-[#07e776] text-black font-semibold rounded">Register</button>

            {{-- <a href="{{ route('google.login') }}" class="inline-flex items-center gap-2 px-4 py-2 border rounded hover:bg-gray-100">
                <img src="https://www.google.com/favicon.ico" class="w-4 h-4" alt="Google"> Register with Google
            </a> --}}
        </div>
    </form>

    <p class="mt-4 text-sm text-gray-600">Already have an account? <a href="{{ route('login') }}" class="text-blue-600">Login</a></p>
</div>
</x-guest-layout>
