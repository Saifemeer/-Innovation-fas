<!--footer-->
<footer
  id="footer" class="relative bg-fixed bg-center bg-no-repeat bg-cover"
  style="background-image:url('https://storage.googleapis.com/a1aa/image/50cd71af-ae34-43ff-7fd5-3a9ff6849319.jpg');"
  data-animate="up">

  <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-black opacity-80"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 py-16 grid gap-12 lg:grid-cols-3 text-gray-300">

    <!-- Brand & Social -->
    <div class="space-y-6">
      <h2 class="text-4xl font-bold text-accent">{{ $footer->brand_name ?? '' }}</h2> 
      
      <div class="flex items-center gap-2"> 
        <img
          src="image/Untitled-1 copy.png"
          alt="FAS Innovations Logo"
          class="h-16 w-16" 
        />
        <span class="text-xl font-semibold text-gray-300">{{ $footer->tagline ?? '' }}</span> 
      </div>

      <p class="max-w-xs leading-relaxed">
        {{ $footer->about ?? '' }}
      </p>
      
      <div class="flex space-x-4 text-2xl">
        @if($footer->twitter)<a href="{{ $footer->twitter }}" class="hover:text-accent transition-colors"><i class="fab fa-x-twitter"></i></a>@endif
        @if($footer->facebook)<a href="{{ $footer->facebook }}" class="hover:text-accent transition-colors"><i class="fab fa-facebook-f"></i></a>@endif
        @if($footer->instagram)<a href="{{ $footer->instagram }}" class="hover:text-accent transition-colors"><i class="fab fa-instagram"></i></a>@endif
        @if($footer->linkedin)<a href="{{ $footer->linkedin }}" class="hover:text-accent transition-colors"><i class="fab fa-linkedin-in"></i></a>@endif
      </div>
    </div>

    <!-- Links, Newsletter, Contact -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-10 lg:col-span-2">
      
      <!-- Static service links -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-4"> 
        <ul class="space-y-2">
          <li><a href="#" class="hover:text-accent transition-colors">App Development</a></li>
          <li><a href="#" class="hover:text-accent transition-colors">Web Development</a></li>
          <li><a href="#" class="hover:text-accent transition-colors">E-commerce store Optimization</a></li>
        </ul>
        <ul class="space-y-2">
          <li><a href="#" class="hover:text-accent transition-colors">Animation</a></li>
          <li><a href="#" class="hover:text-accent transition-colors">Graphics, 2D/3D</a></li>
          <li><a href="#" class="hover:text-accent transition-colors">Social Media Marketing</a></li>
        </ul>
      </div>

      <!-- Newsletter (with login check) -->
      <div>
        <h3 class="mb-4 text-white font-bold uppercase">Newsletter</h3>
        <form 
          class="flex flex-col sm:flex-row gap-2"
          action="{{ route('admin.Newsletter.store') }}"
          method="POST"
          onsubmit="@if(!Auth::check()) event.preventDefault(); alert('Please login to subscribe!'); @endif"
        >
          @csrf
          <input type="email" name="email" placeholder="Your email" required
            class="w-full px-4 py-2 rounded-md border border-gray-600 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent"/>
          <button type="submit"
            class="px-4 py-2 bg-accent text-white font-medium rounded-md hover:bg-accent-dark transition-colors">
            Subscribe
          </button>
        </form>
      </div>

      <!-- Contact Info -->
      <address class="not-italic space-y-4">
        <h3 class="text-white font-bold uppercase mb-2">Get in Touch</h3>
        <p class="flex items-center gap-2">
          <i class="fas fa-map-marker-alt"></i>
          {{ $footer->address ?? '' }}
        </p>
        <p class="flex items-center gap-2">
          <i class="fas fa-phone-alt"></i>
          <a href="tel:{{ $footer->phone }}" class="hover:text-accent transition-colors">{{ $footer->phone ?? '' }}</a>
        </p>
        <p class="flex items-center gap-2">
          <i class="fas fa-envelope"></i>
          <a href="mailto:{{ $footer->email }}" class="hover:text-accent transition-colors">{{ $footer->email ?? '' }}</a>
        </p>
      </address>
    </div>
  </div>
</footer>
