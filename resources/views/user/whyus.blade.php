<section id="why-us" class="relative overflow-hidden min-h-screen flex flex-col items-center justify-center px-4 py-16 bg-black text-white" data-animate="up">

  <div class="max-w-7xl w-full relative z-10">
    <div class="text-center mb-12 px-4 sm:px-0">
      <h2 class="font-extrabold text-3xl sm:text-4xl md:text-5xl tracking-tight">
        Why Choose Us
      </h2>
      <p class="text-sm sm:text-base mt-3 max-w-2xl mx-auto font-medium text-gray-300">
        We combine experience, innovation, and seamless execution to deliver top-tier solutions.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
      @forelse($whyChooseUs as $item)
        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-5 hover:bg-white/15 transition-all duration-300 border border-white/10">
          <div class="flex items-start space-x-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#07E776] flex items-center justify-center">
              <i class="{{ $item->icon ?? 'fas fa-star' }} text-black text-lg"></i>
            </div>
            <div>
              <h3 class="font-bold text-base sm:text-lg">{{ $item->title }}</h3>
              <p class="text-xs sm:text-sm text-gray-300 mt-1">
                {{ $item->short_description }}
              </p>
            </div>
          </div>
        </div>
      @empty
        <div class="text-center text-gray-400 col-span-3">No features added yet.</div>
      @endforelse
    </div>
  </div>
</section>
