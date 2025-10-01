<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>FAS innovation</title>
    <script src="https://cdn.tailwindcss.com"></script>
     @vite(['resources/css/custom.css', 'resources/js/custom.js'])
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700;900&display=swap"
      rel="stylesheet"
    />
   </head>
<body class="relative overflow-x-hidden scroll-smooth">
  <!-- Navbar -->
<nav class="absolute top-0 left-0 w-full z-20 bg-gradient-to-b from-black/40 to-transparent backdrop-blur-sm">
  <div class="flex items-center justify-between px-6 py-4">
    <a href="#" class="flex items-center">
      <img src="image/Untitled-1 copy.png" alt="fas Innovative" class="h-20 w-auto select-none" />
    </a>

    <!-- Mobile Hamburger -->
    <div class="md:hidden">
      <button id="menu-toggle" class="text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#07E776] rounded z-30" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
        </svg>
      </button>
    </div>

    <!-- Desktop Nav -->
   <ul class="hidden md:flex items-center space-x-8 text-white font-semibold text-sm">
      <li><a class="hover:text-[#07E776]" href="#home">Home</a></li>
      <li><a class="hover:text-[#07E776]" href="#services">Services</a></li>
      <li><a class="hover:text-[#07E776]" href="#why-us">whyChooseUs</a></li>
      <li><a class="hover:text-[#07E776]" href="#portfolio">Portfolio</a></li>
      <li><a class="hover:text-[#07E776]" href="#team">Team</a></li>

      <!-- Dropdown -->
      <li class="relative group cursor-pointer">
        <span class="flex items-center hover:text-[#07E776]" tabindex="0">
          Menu
          <svg class="ml-1 w-3.5 h-3.5 text-white group-hover:text-[#07E776]" viewBox="0 0 24 24">
            <path fill="currentColor" d="M7 10l5 5 5-5z"/>
          </svg>
        </span>
        <ul class="absolute left-0 mt-2 w-48 bg-[#161616] border border-[#07E776] rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity duration-300 z-30">
          <li><a class="block px-4 py-2 hover:bg-[#07E776] hover:text-[#161616]" href="#why-us">About</a></li>
          <li><a class="block px-4 py-2 hover:bg-[#07E776] hover:text-[#161616]" href="#pricing-root">Pricing</a></li>
          <li><a class="block px-4 py-2 hover:bg-[#07E776] hover:text-[#161616]" href="#faq">FAQs</a></li>
          <li><a class="block px-4 py-2 hover:bg-[#07E776] hover:text-[#161616]" href="#footer">Terms</a></li>
          <li><a class="block px-4 py-2 hover:bg-[#07E776] hover:text-[#161616]" href="#blogs">Blogs</a></li>
        </ul>
      </li>

      <li><a class="hover:text-[#07E776]" href="#blogs">Blogs</a></li>
    </ul>

    <!-- ✅ Auth Buttons -->
<div class="hidden md:flex items-center space-x-3">
    @auth
        @if(Auth::user()->hasVerifiedEmail())
            <span class="text-white font-semibold">Hi, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold text-xs uppercase px-4 py-2 rounded shadow transition">
                    Logout
                </button>
            </form>
        @else
            <!-- Agar user email verify nahi hai -->
            <a href="{{ route('verification.notice') }}" class="bg-yellow-400 text-black font-bold text-xs uppercase px-4 py-2 rounded shadow hover:translate-y-0.5 transition">
                Verify Email
            </a>
        @endif
    @endauth

    @guest
        <a href="{{ route('login') }}" class="bg-[#07E776] text-black font-bold text-xs uppercase px-4 py-2 rounded shadow hover:translate-y-0.5 transition">
            Login
        </a>
        <a href="{{ route('register') }}" class="bg-gradient-to-r from-[#07E776] to-[#065f4a] text-white font-bold text-xs uppercase px-4 py-2 rounded shadow hover:translate-y-0.5 transition">
            Register
        </a>
    @endguest
</div>


    {{-- <button class="hidden md:block bg-gradient-to-r from-[#07E776] to-[#065f4a] text-white font-bold text-xs uppercase px-5 py-2 rounded shadow-[0_10px_25px_-5px_rgba(7,231,118,0.4),_0_8px_10px_-6px_rgba(7,231,118,0.25)] hover:translate-y-0.5 transition-all">
      GET QUOTES
    </button> --}}
  </div>
</nav>

<!-- Mobile Menu -->
<div id="mobile-menu" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
  <div class="relative ml-auto h-full w-[85%] max-w-sm bg-[#161616] flex flex-col p-6 overflow-y-auto shadow-xl transition-transform duration-300 ease-out translate-x-full" id="mobile-panel">
    <div class="flex justify-between items-center mb-8">
      <img src="image/Untitled-1 copy.png" alt="Logo" class="h-10" />
      <button id="close-menu" class="text-white text-2xl leading-none px-2 py-1 rounded hover:text-[#07E776]">&times;</button>
    </div>
    <ul class="space-y-6 text-white text-lg">
      <li><a class="hover:text-[#07E776]" href="#home">Home</a></li>
      <li><a class="hover:text-[#07E776]" href="#services">Services</a></li>
      <li><a class="hover:text-[#07E776]" href="#portfolio">Portfolio</a></li>
      <li><a class="hover:text-[#07E776]" href="#testimonials">Testimonials</a></li>
      <li><a class="hover:text-[#07E776]" href="#team">Team</a></li>
      <li><a class="hover:text-[#07E776]" href="#blogs">News</a></li>
      <li><a class="hover:text-[#07E776]" href="#why-us">About</a></li>
      <li><a class="hover:text-[#07E776]" href="#pricing-root">Pricing</a></li>
      <li><a class="hover:text-[#07E776]" href="#faq">FAQs</a></li>
      <li><a class="hover:text-[#07E776]" href="#footer">Terms</a></li>
      <li><a class="hover:text-[#07E776]" href="#footer">Privacy</a></li>
      <li><a class="hover:text-[#07E776]" href="#blogs">Blogs</a></li>
    </ul>

    <!-- ✅ Auth Buttons for Mobile -->
    <div class="mt-6">
        @auth
            <span class="block text-[#07E776] font-semibold mb-2">Hi, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="block w-full text-center bg-[#07E776] text-black font-bold px-4 py-2 rounded mb-2">Login</a>
            <a href="{{ route('register') }}" class="block w-full text-center bg-gradient-to-r from-[#07E776] to-[#065f4a] text-white px-4 py-2 rounded">Register</a>
        @endguest
    </div>
  </div>
</div>
