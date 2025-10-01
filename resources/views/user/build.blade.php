<div id="contact" class="relative w-full min-h-[300px] overflow-hidden bg-gradient-to-br from-gray-900/10 to-gray-800/20" data-animate="up">
    {{-- Optional: Session message for success --}}
    {{-- @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif --}}

    <div class="absolute inset-0 overflow-hidden">
        <img
            alt="Modern tech background with abstract geometric patterns"
            class="w-full h-full object-cover opacity-20 scale-110 animate-pulse-slow"
            height="300"
            src="https://storage.googleapis.com/a1aa/image/c3e66dce-2a2f-46dc-be9d-a4480cf5f3a2.jpg"
            width="1920"
        />
        <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-transparent to-black/20"></div>
    </div>

    <div class="relative max-w-2xl mx-4 md:mx-8 lg:mx-auto my-12 p-8 md:p-10 rounded-2xl border border-white/10 bg-black/40 backdrop-blur-xl shadow-2xl
                 transition-all duration-500 ease-in-out hover:shadow-glow hover:scale-[1.02]">
        <div class="absolute -top-3 -left-3 w-6 h-6 border-t-2 border-l-2 border-[#07e776] rounded-tl-xl"></div>
        <div class="absolute -top-3 -right-3 w-6 h-6 border-t-2 border-r-2 border-[#07e776] rounded-tr-xl"></div>
        <div class="absolute -bottom-3 -left-3 w-6 h-6 border-b-2 border-l-2 border-[#07e776] rounded-bl-xl"></div>
        <div class="absolute -bottom-3 -right-3 w-6 h-6 border-b-2 border-r-2 border-[#07e776] rounded-br-xl"></div>

        <div class="text-center">
            <h2 class="text-2xl md:text-3xl font-bold mb-4 bg-clip-text text-transparent bg-gradient-to-r from-[#07e776] to-[#00ffcc]
                       animate-text-gradient">
                Let's Build Something Amazing
            </h2>

            <p class="text-white/90 text-sm md:text-base mb-8 px-2 md:px-4 transition-colors duration-300 hover:text-white">
                Our team delivers cutting-edge solutions tailored to your needs. Share your vision with us and let's create
                something extraordinary together.
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                @php
                    // Check if user is logged in and email is verified
                    $isUserVerified = Auth::check() && Auth::user()->hasVerifiedEmail();
                @endphp

                <a href="javascript:void(0)"
                    @if($isUserVerified)
                        {{-- This line opens the modal (your original working code) --}}
                        onclick="document.getElementById('contactModal').classList.remove('hidden')"
                    @else
                        onclick="alert('Please login and verify your email to start a project!')"
                    @endif
                    class="group relative flex items-center gap-3 bg-gradient-to-r from-[#07e776] to-[#00ffcc] text-black font-medium text-sm md:text-base
                           px-6 py-3 rounded-full overflow-hidden transition-all duration-300 hover:shadow-glow-green
                           before:absolute before:inset-0 before:bg-white before:opacity-10 before:rounded-full
                           before:transition before:duration-500 before:ease-out hover:before:scale-150 hover:before:opacity-0">
                    <span class="relative z-10 flex items-center gap-2">
                        <i class="fas fa-paper-plane text-xs md:text-sm"></i>
                        <span>Start Your Project</span>
                    </span>
                    <span class="absolute right-0 w-8 h-8 rounded-full bg-[#07e776]/20 group-hover:animate-ping"></span>
                </a>

                <a href="javascript:void(0)"
                    @if($isUserVerified)
                        onclick="window.open('https://wa.me/923256633927?text=Hello, I want to start a project with you.','_blank')"
                    @else
                        onclick="alert('Please login and verify your email to start a chat!')"
                    @endif
                    class="group relative flex items-center gap-3 border-2 border-[#07e776]/30 text-[#07e776] font-medium text-sm md:text-base
                           px-6 py-3 rounded-full overflow-hidden transition-all duration-300 hover:bg-[#07e776]/10
                           hover:text-white hover:shadow-glow-green/50">
                    <i class="fab fa-whatsapp text-xs md:text-sm"></i>
                    <span>Quick Chat</span>
                </a>

            </div>

            <div class="mt-6 pt-4 border-t border-white/10">
                <p class="text-xs text-white/60 italic">
                    <i class="far fa-clock mr-1"></i> Typically respond within 24 hours
                </p>
            </div>
        </div>
    </div>

    <div id="contactModal" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
        <div class="bg-gray-900 p-6 rounded-lg shadow-lg w-full max-w-lg relative">

            <button 
                type="button" 
                {{-- **CRITICAL FIX: Removed closeModal() and replaced with inline DOM code** --}}
                onclick="document.getElementById('contactModal').classList.add('hidden')" 
                class="absolute top-3 right-3 text-gray-400 hover:text-white text-2xl z-40">
                &times;
            </button>


            <h2 class="text-2xl font-bold text-white mb-4 text-center">Contact Us</h2>

            <form action="{{ route('admin.contact.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <input type="text" name="name" placeholder="Your Name"
                            class="w-full px-4 py-2 rounded-md bg-transparent border border-green-500 text-white focus:outline-none focus:ring-2 focus:ring-green-400" required>
                </div>

                <div>
                    <input type="email" name="email" placeholder="Your Email"
                            class="w-full px-4 py-2 rounded-md bg-transparent border border-green-500 text-white focus:outline-none focus:ring-2 focus:ring-green-400" required>
                </div>

                <div>
                    <input type="text" name="phone" placeholder="Your Phone"
                            class="w-full px-4 py-2 rounded-md bg-transparent border border-green-500 text-white focus:outline-none focus:ring-2 focus:ring-green-400">
                </div>

                <div>
                    <textarea name="message" rows="4" placeholder="Your Message"
                                class="w-full px-4 py-2 rounded-md bg-transparent border border-green-500 text-white focus:outline-none focus:ring-2 focus:ring-green-400" required></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-md transition">
                    Send Message
                </button>
            </form>
        </div>
    </div>

    <script>
        // Note: openModal and closeModal functions have been removed
        // because we are using inline JavaScript (document.getElementById(...))
        // on the buttons themselves for maximum reliability.
    </script>

    <div class="absolute top-10 left-10 w-16 h-16 rounded-full bg-[#07e776]/10 blur-xl animate-float"></div>
    <div class="absolute bottom-20 right-10 w-20 h-20 rounded-full bg-[#00ffcc]/10 blur-xl animate-float-reverse"></div>
</div>