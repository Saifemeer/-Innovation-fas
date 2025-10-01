<!-- Newsletter Blade -->
<section
  aria-labelledby="newsletter-heading" id="newsletter"
  class="relative flex flex-col justify-center text-center overflow-hidden
         bg-black py-8 sm:py-12 md:py-16 lg:py-20
         px-4 sm:px-6 lg:px-8 text-white"
 data-animate="up"
>
  <!-- Decorative floating circles -->
  <div class="absolute inset-0 pointer-events-none">
    <span class="absolute w-72 h-72 bg-white opacity-5 rounded-full -top-10 -left-10 animate-pulse"></span>
    <span class="absolute w-48 h-48 bg-white opacity-5 rounded-full -bottom-16 -right-5 animate-pulse delay-2000"></span>
  </div>

  <div class="relative z-10 max-w-4xl mx-auto">
    <!-- Header -->
    <h2
      id="newsletter-heading"
      class="inline-flex items-center justify-center gap-2
             text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold"
    >
      Stay Updated
      <img
        src="https://storage.googleapis.com/a1aa/image/226cccef-5495-40c6-8bbf-294999e157b7.jpg"
        alt="Rocket icon"
        class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 lg:w-9 lg:h-9 animate-bounce"
      />
    </h2>

    <!-- Description -->
    <p class="mt-3 sm:mt-4 text-sm sm:text-base md:text-lg lg:text-xl text-white/75 max-w-2xl mx-auto px-2">
      Subscribe to our newsletter and never miss out on the latest updates, offers, and insights.
    </p>

    <!-- Messages -->
    <div class="max-w-xl mx-auto mt-6">
      {{-- @if(session('success'))
        <div class="bg-green-800/80 border border-green-700 text-green-100 p-3 rounded-lg mb-4 flex items-start gap-3">
          <svg class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="none">
            <path d="M7 10l2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <div class="text-sm">{{ session('success') }}</div>
        </div>
      @endif --}}
      @if(session('error'))
        <div class="bg-red-800/80 border border-red-700 text-red-100 p-3 rounded-lg mb-4 flex items-start gap-3">
          <svg class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="none">
            <path d="M10 6v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 14h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <div class="text-sm">{{ session('error') }}</div>
        </div>
      @endif
      @if($errors->any())
        <div class="bg-red-900/80 border border-red-700 text-red-100 p-3 rounded-lg mb-4">
          <ul class="text-sm list-disc list-inside">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>

    <!-- Form -->
    <form
      action="{{ route('admin.Newsletter.store') }}"
      method="POST"
      class="mt-6 sm:mt-8 max-w-xl mx-auto grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-3"
      novalidate
      onsubmit="@if(!Auth::check()) event.preventDefault(); alert('Please login to subscribe!'); @endif"
    >
      @csrf
      <label for="email" class="sr-only">Email address</label>
      <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email') }}"
        required
        placeholder="Enter your email"
        class="w-full px-5 py-3 rounded-full bg-white text-black placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#07e776] focus:ring-offset-2"
        aria-describedby="email-help"
      />

      <button
        type="submit"
        class="inline-flex items-center justify-center gap-2 px-6 py-3
               bg-[#07e776] text-black font-semibold rounded-full
               hover:bg-[#06d969] transition"
      >
        <i class="fas fa-paper-plane text-sm"></i>
        <span>Subscribe</span>
      </button>
    </form>

    <!-- Small helper / privacy -->
    <p id="email-help" class="mx-auto mt-4 text-xs sm:text-sm text-white/60 max-w-md flex items-center justify-center gap-2">
      <i class="far fa-lock"></i>
      We respect your privacy. No spam, only valuable content.
    </p>
  </div>
</section>
