@extends('user.main')
@section('main-container')

<!-- Hero Section -->
<main id="home" class="relative z-10 w-full px-4 sm:px-6 flex flex-col md:flex-row items-center md:items-start gap-6 md:gap-12 py-12 pt-28">

  <!-- Background image + subtle glows -->
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
    <img alt="Abstract background" class="w-full h-full object-cover object-top pointer-events-none select-none" src="https://zrtechsolutions.com/demo/html/nexonix/assets/images/hero-bg.png" />
    <div class="absolute -top-10 -left-10 h-72 w-72 rounded-full bg-[#07E776]/20 blur-3xl"></div>
    <div class="absolute bottom-[-60px] right-[-40px] h-96 w-96 rounded-full bg-emerald-300/10 blur-3xl"></div>
    <canvas id="spiderWeb" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>
  </div>

  <section class="flex-1 max-w-full md:max-w-2xl text-white select-none w-full">
    <div class="space-y-3">
      <p class="text-xs uppercase tracking-[0.2em] text-white/60" data-animate="up">We craft digital experiences</p>
      <h1 class="font-extrabold text-4xl sm:text-5xl md:text-[3.5rem] leading-tight text-[#07E776] md:whitespace-nowrap" data-animate="up">Elevate Your</h1>
      <h2 class="font-extrabold text-4xl sm:text-5xl md:text-[3.5rem] leading-tight pb-2 bg-gradient-to-r from-white to-white/70 bg-clip-text text-transparent" data-animate="up">Digital Presence</h2>
      <p class="mt-3 text-sm sm:text-base text-[#07E776]/80 max-w-lg" data-animate="up">Innovative, modern, and cutting-edge solutions tailored for you.</p>
    </div>

    <ul class="mt-6 space-y-3 sm:space-y-4 max-w-md">
      @php
        $features = [
          'Custom Web Development',
          'Custom App Development',
          'E-commerce Optimization',
          'Animation',
          'Graphics, 2D/3D',
          'Social Media Marketing'
        ];
      @endphp
      @foreach($features as $feature)
        <li class="flex items-start gap-3 text-sm sm:text-base" data-animate="up">
          <span class="w-6 h-6 sm:w-7 sm:h-7 bg-[#07E776]/20 text-[#07E776] ring-1 ring-[#07E776]/30 rounded-full flex items-center justify-center mt-0.5">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 13l4 4L19 7" />
            </svg>
          </span>
          <span>{{ $feature }}</span>
        </li>
      @endforeach
    </ul>

    <!-- Buttons -->
    <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4">
      <!-- Explore Services (no login check) -->
      <a class="border border-[#07E776] text-[#07E776] rounded-full px-6 py-2.5 text-sm text-center hover:bg-[#07E776] hover:text-[#161616] transition-colors" href="#" data-animate="up">
        Explore Services
      </a>

      <!-- GET STARTED with login check -->
      <a href="javascript:void(0);"
         onclick="
           @if(Auth::check())
             window.open('https://wa.me/923256633927?text=Hello,%20I%20want%20to%20get%20started%20with%20your%20services.', '_blank');
           @else
             alert('Please login to start a project!');
           @endif
         "
         class="bg-gradient-to-r from-[#07E776] to-[#065f4a] text-white font-bold px-6 py-2.5 rounded shadow-[0_10px_25px_-5px_rgba(7,231,118,0.4),_0_8px_10px_-6px_rgba(7,231,118,0.25)] hover:translate-y-0.5 transition-all text-sm sm:text-base w-full sm:w-auto"
         data-animate="up">
        GET STARTED
      </a>
    </div>

  </section>
</main>

@endsection
