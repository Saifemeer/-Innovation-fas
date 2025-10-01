<x-guest-layout>
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg border border-green-200">
        <h2 class="text-3xl font-bold mb-6 text-center text-[#00C161]">Login</h2>

        @if(session('status'))
            <div class="mb-4 text-sm text-green-600 bg-green-50 border border-green-200 rounded p-2">
                {{ session('status') }}
            </div>
        @endif

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00C161]" />
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required autocomplete="current-password" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00C161]" />
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="text-[#00C161] focus:ring-[#00C161] rounded border-gray-300">
                    <span class="ml-2">Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-[#00C161] font-medium hover:underline">Forgot password?</a>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col gap-3">
                <button type="submit" class="w-full py-3 bg-[#00C161] text-white font-semibold rounded-lg shadow-md hover:bg-[#00a855] transition">
                    Login
                </button>

                {{-- <a href="{{ route('google.login') }}" class="w-full inline-flex items-center justify-center gap-2 py-3 border rounded-lg hover:bg-gray-50 transition">
                    <img src="https://www.google.com/favicon.ico" class="w-5 h-5" alt="Google"> Login with Google
                </a> --}}
            </div>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don’t have an account? 
            <a href="{{ route('register') }}" class="text-[#00C161] font-medium hover:underline">Register</a>
        </p>
    </div>
</x-guest-layout>
