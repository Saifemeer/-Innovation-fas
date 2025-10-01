<!--contour-->
<div id="testimonials" class="client bg-gradient-to-br from-gray-950 via-gray-900 to-black text-white font-poppins min-h-screen flex items-center justify-center p-6 relative overflow-hidden" data-animate="up">
  <!-- Floating decorative elements -->
  <div class="absolute top-20 left-20 w-64 h-64 rounded-full bg-[#07e776]/10 blur-3xl opacity-30 animate-float"></div>
  <div class="absolute bottom-20 right-20 w-48 h-48 rounded-full bg-[#07e776]/10 blur-3xl opacity-30 animate-float-reverse"></div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 max-w-6xl w-full relative z-10">
    
    @foreach($stats as $stat)
    <!-- Card -->
    <div class="relative bg-gray-900/60 backdrop-blur-md border border-gray-800 rounded-3xl p-8 sm:p-10 flex flex-col items-center text-center transition-all duration-500 hover:bg-gray-800/70 hover:shadow-[0_0_30px_rgba(7,231,118,0.2)] group">
      <!-- Icon container -->
      <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-20 h-20 rounded-2xl bg-gradient-to-br from-[#07e776] to-[#00ffa3] flex items-center justify-center shadow-[0_0_20px_rgba(7,231,118,0.4)] group-hover:shadow-[0_0_30px_rgba(7,231,118,0.6)] transition-shadow duration-300">
        <div class="w-16 h-16 rounded-xl bg-gray-900 flex items-center justify-center">
          <i class="{{ $stat->icon }} text-3xl text-[#07e776]"></i>
        </div>
      </div>

      <!-- Number -->
      <h2 class="mt-12 text-5xl font-extrabold tracking-tight bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent group-hover:text-[#07e776] transition-colors duration-300">
        <span class="counter">{{ $stat->value }}</span>{{ $stat->unit }}
      </h2>

      <!-- Title -->
      <h3 class="mt-4 text-xl font-semibold group-hover:text-[#07e776] transition-colors duration-300">{{ $stat->title }}</h3>

      <!-- Description -->
      <p class="mt-3 text-sm text-gray-400 max-w-xs group-hover:text-gray-300 transition-colors duration-300">
        {{ $stat->description }}
      </p>

      <!-- Divider -->
      <div class="mt-6 w-20 h-0.5 bg-gradient-to-r from-transparent via-[#07e776] to-transparent group-hover:via-[#00ffa3] transition-colors duration-300"></div>
    </div>
    @endforeach

  </div>
</div>
