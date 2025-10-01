@include('user.header')

{{-- ✅ Success message here --}}
@if(session('success'))
    <div id="success-alert" class="w-full max-w-2xl mx-auto mt-24 relative z-50">
        <div class="bg-green-50 border border-green-300 text-green-800 px-6 py-4 rounded-lg shadow-md flex items-center justify-between">
            <div class="flex items-center gap-2">
                <!-- Success Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <!-- Close Button -->
            <button onclick="document.getElementById('success-alert').remove()" class="text-green-600 hover:text-green-800">
                ✕
            </button>
        </div>
    </div>

    <script>
        // Auto-hide after 4 seconds
        setTimeout(() => {
            let alertBox = document.getElementById('success-alert');
            if (alertBox) {
                alertBox.style.transition = "opacity 0.5s ease";
                alertBox.style.opacity = "0";
                setTimeout(() => alertBox.remove(), 500); // remove after fade
            }
        }, 4000);
    </script>
@endif


@yield('main-container')

@include('user.servicescards')
@include('user.whyus')
@include('user.potfolio')
@include('user.price')
@include('user.countour')
@include('user.ourteam')
@include('user.faq')
@include('user.build')
@include('user.blog')
@include('user.newsletter')
@include('user.footer')
