
 

<!--potfolio-->
   <div id="portfolio" class="max-w-7xl mx-auto px-4 py-16" data-animate="up">
   <!-- Header Section -->
   <div class="text-center mb-12">
      <h2 class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#07e776] to-[#05c462] text-4xl md:text-5xl mb-4">
         Our Portfolio
      </h2>
      <p class="text-gray-300 text-lg md:text-xl max-w-3xl mx-auto">
         Explore our latest creative works and development projects that showcase innovation and excellence.
      </p>
   </div>

 <div class="flex flex-wrap justify-center gap-3 mb-10">
   <button data-filter="all" 
           class="px-6 py-2 rounded-full bg-[#07e776] text-black font-semibold hover:bg-[#05c462] transition-colors">
      All
   </button>

   @foreach($categories as $category)
      <button data-filter="{{ strtolower($category->name) }}" 
              class="px-6 py-2 rounded-full border border-gray-600 text-gray-300 hover:border-[#07e776] hover:text-[#07e776] transition-all">
         {{ $category->name }}
      </button>
   @endforeach
</div>



<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="portfolioGrid">
   @foreach($items as $item)
      <div class="group relative overflow-hidden rounded-xl bg-gray-900 cursor-pointer transform transition-all duration-300 hover:-translate-y-2"
           data-category="{{ strtolower($item->category->name) }}">
         <div class="aspect-w-16 aspect-h-12 overflow-hidden">
            <img alt="{{ $item->title }}" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110" 
                 src="{{ asset('storage/'.$item->image) }}"/>
         </div>
         <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
               <span class="inline-block px-3 py-1 text-xs font-semibold bg-[#07e776] text-black rounded-full mb-3">
                  {{ $item->category->name }}
               </span>
               <h3 class="text-xl font-bold text-white mb-2">{{ $item->title }}</h3>
               <p class="text-gray-300 text-sm mb-4">{{ $item->description }}</p>
               @if($item->project_url)
                  <a href="{{ $item->project_url }}" target="_blank" 
                     class="inline-flex items-center text-[#07e776] hover:text-white transition-colors">
                     View Project 
                     <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                     </svg>
                  </a>
               @endif
            </div>
         </div>
      </div>
   @endforeach
</div>



   <!-- View More Button -->
   <div class="text-center mt-12">
   <a href="#" class="px-8 py-3 bg-[#07e776] text-black font-bold rounded-lg hover:bg-[#05c462] transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-[#07e776]/50">
      View All Projects
   </a>
</div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll("[data-filter]");
    const items = document.querySelectorAll("#portfolioGrid > div");

    buttons.forEach(button => {
        button.addEventListener("click", () => {
            const category = button.getAttribute("data-filter");

            // Active button highlight karna (optional)
            buttons.forEach(btn => btn.classList.remove("bg-[#07e776]", "text-black"));
            button.classList.add("bg-[#07e776]", "text-black");

            items.forEach(item => {
                if (category === "all" || item.dataset.category === category) {
                    item.style.display = "block"; 
                } else {
                    item.style.display = "none"; 
                }
            });
        });
    });
});
</script>

