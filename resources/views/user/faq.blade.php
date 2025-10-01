<!--faq-->
<div id="faq" class="bg-black text-white min-h-screen flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-8 sm:py-12 md:py-16" data-animate="up">
    <!-- Header Section -->
    <h1 class="font-poppins font-extrabold text-2xl sm:text-3xl md:text-4xl lg:text-5xl mb-3 md:mb-4 text-center text-[#07e776] max-w-4xl">
      Frequently Asked Questions
    </h1>
    <p class="text-white text-xs sm:text-sm md:text-base lg:text-lg font-semibold mb-8 md:mb-10 lg:mb-12 text-center max-w-xs sm:max-w-md md:max-w-lg lg:max-w-2xl px-2">
      Find answers to common questions with clear and precise explanations.
    </p>
    
    <!-- FAQ Container -->
    <div class="w-full max-w-xl md:max-w-2xl lg:max-w-3xl xl:max-w-4xl space-y-3 sm:space-y-4 md:space-y-5">
      @foreach($faqs as $faq)
        <div class="bg-[#07e776] bg-opacity-10 rounded-md px-4 sm:px-6 md:px-8 py-3 sm:py-4 md:py-5 text-white font-semibold text-sm sm:text-base md:text-lg transition-all duration-300 hover:shadow-lg hover:shadow-[#07e776]/50 hover:bg-opacity-15">
          <button aria-expanded="false" aria-controls="faq{{ $faq->id }}" 
            class="flex items-center gap-2 sm:gap-3 md:gap-4 w-full focus:outline-none focus:ring-2 focus:ring-[#07e776] focus:ring-opacity-50 rounded" 
            onclick="toggleFaq('faq{{ $faq->id }}', this)">
            <span class="flex items-center justify-center w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7 rounded-full bg-[#07e776] text-black text-xs sm:text-sm md:text-base flex-shrink-0 transition-transform duration-300">
              <i class="fas fa-question"></i>
            </span>
            <span class="text-left flex-1 text-sm sm:text-base md:text-lg">{{ $faq->question }}</span>
            <i class="fas fa-chevron-down ml-2 sm:ml-3 md:ml-4 transition-transform duration-300 text-xs sm:text-sm md:text-base"></i>
          </button>
          <div id="faq{{ $faq->id }}" class="mt-3 sm:mt-4 text-white text-xs sm:text-sm md:text-base lg:text-lg hidden pl-7 sm:pl-9 md:pl-11 pr-2">
            {{ $faq->answer }}
          </div>
        </div>
      @endforeach
    </div>
</div>
