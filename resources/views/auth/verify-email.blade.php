
<x-guest-layout>
    <div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow-lg text-center">
        <h2 class="text-2xl font-bold text-[#00C161] mb-3">Verify Your Email</h2>
        <p class="text-sm text-gray-600 mb-4">
            Thanks for signing up! Before getting started, please verify your email
            by clicking on the link we just sent. <br />
            Didn’t get the email? Don’t worry, we can send you another.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 text-sm font-medium text-green-600 bg-green-50 border border-green-200 rounded p-3">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-4">
            <!-- Resend Button -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="px-5 py-2 rounded-lg font-semibold text-white bg-[#00C161] hover:bg-[#00a855] shadow-md transition">
                    Resend Verification Email
                </button>
            </form>

            <!-- Logout -->
            {{-- <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="px-5 py-2 rounded-lg font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 transition">
                    Log Out
                </button>
            </form> --}}
        </div>
    </div>
</x-guest-layout>

