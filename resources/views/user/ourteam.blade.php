<section id="team" class="max-w-7xl mx-auto px-4 py-16 text-center bg-gradient-to-br from-[#0a0a0a] to-[#121212] text-white" data-animate="up">
  <div class="max-w-3xl mx-auto">
    <h2 class="text-[#07e776] font-bold text-3xl md:text-4xl mb-1 tracking-tight">Meet Our Visionary Leaders</h2>
    <p class="text-[#c9c9c9] text-base md:text-lg mb-12 max-w-2xl mx-auto">Pioneering innovation with passion and expertise to shape the future</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 max-w-6xl mx-auto">
    @foreach($members as $member)
      <div class="relative rounded-3xl overflow-hidden shadow-2xl transition-transform duration-300 hover:scale-[1.03]">
        <div class="aspect-w-3 aspect-h-4">
          <img alt="{{ $member->name }}" class="w-full h-full object-cover rounded-t-3xl" src="{{ $member->image ? asset('storage/' . $member->image) : 'https://via.placeholder.com/600x800' }}"/>
        </div>
        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/90 to-transparent px-6 py-5">
          <div class="flex items-end">
            <div>
              <h3 class="text-white font-semibold text-lg md:text-xl mb-1">{{ $member->name }}</h3>
              <p class="text-[#a0e8cc] text-sm md:text-base">{{ $member->title }}</p>
            </div>
            <div class="ml-auto">
              @if($member->social_link)
                <a href="{{ $member->social_link }}" class="text-[#07e776] hover:text-white transition-colors" target="_blank" rel="noopener">
                  <!-- icon -->
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                  </svg>
                </a>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>
