<!-- Blogs -->
<section id="blogs" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

  <!-- Title -->
  <div class="text-center mb-16">
    <h2 class="text-4xl font-black bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-green-300">
      Our Latest Blogs
    </h2>
    <p class="mt-4 text-gray-400 text-sm">
      Stay updated with the latest industry trends and insights.
    </p>
  </div>

  <!-- Blog Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($blogs as $blog)
      <a href="javascript:void(0)" 
         onclick="openModal({{ $blog->id }})"
         class="group block transition-all duration-300 hover:-translate-y-1">
        <div class="bg-black rounded-xl overflow-hidden border border-green-500/20 shadow-lg hover:shadow-green-500/10 hover:border-green-400 transition-all duration-300">
          <div class="relative">
            <!-- Image -->
            <img src="{{ $blog->image ? asset('storage/' . $blog->image) : 'https://via.placeholder.com/600x400' }}"
                 class="w-full h-48 object-cover brightness-90 group-hover:brightness-110 transition-all">

            <!-- Category -->
            <div class="absolute top-4 left-4 px-3 py-1 bg-green-500/90 rounded-full text-xs font-medium text-black">
              {{ $blog->category }}
            </div>
          </div>

          <div class="p-6">
            <h3 class="font-semibold text-xl text-white mb-3 group-hover:text-green-400 transition-colors">
              {{ $blog->title }}
            </h3>
            <div class="flex justify-between items-center text-sm">
              <span class="text-green-400 font-medium">{{ $blog->author }}</span>
              <span class="text-green-400/70">
                {{ $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') : '' }}
              </span>
            </div>
          </div>
        </div>
      </a>

      <!-- Modal (hidden by default) -->
      <div id="modal-{{ $blog->id }}" 
           class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 z-50">
        <div class="bg-white w-11/12 md:w-3/4 lg:w-1/2 rounded-xl shadow-xl p-6 relative max-h-[90vh] overflow-y-auto">
          
          <!-- Close -->
          <button onclick="closeModal({{ $blog->id }})" 
                  class="absolute top-3 right-3 text-gray-600 hover:text-black">✕</button>

          <!-- Modal Content -->
          <div>
            <!-- Image -->
            <img src="{{ $blog->image ? asset('storage/' . $blog->image) : 'https://via.placeholder.com/600x400' }}" 
                 alt="" class="w-full h-64 object-cover rounded-lg mb-4">

            <!-- Category -->
            <div class="text-xs mb-2 px-3 py-1 bg-green-500/80 text-black rounded-full inline-block">
              {{ $blog->category }}
            </div>

            <!-- Title -->
            <h2 class="text-2xl font-bold mb-3 text-gray-900">{{ $blog->title }}</h2>

            <!-- Author & Date -->
            <p class="text-sm text-gray-500 mb-4">
              By <span class="font-semibold text-gray-800">{{ $blog->author }}</span> • 
              {{ $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') : '' }}
            </p>

            <!-- Content -->
            <p class="text-gray-700 leading-relaxed">{{ $blog->content }}</p>
          </div>
        </div>
      </div>
    @empty
      <p class="text-gray-500 col-span-3 text-center">No blogs found.</p>
    @endforelse
  </div>

  <!-- Pagination -->
  <div class="mt-10">
    {{ $blogs->links() }}
  </div>

</section>

<!-- Modal JS -->
<script>
  function openModal(id) {
    document.getElementById('modal-' + id).classList.remove('hidden');
  }
  function closeModal(id) {
    document.getElementById('modal-' + id).classList.add('hidden');
  }
</script>
