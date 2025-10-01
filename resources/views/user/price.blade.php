

<!-- Modern Pricing Section -->
<section id="pricing-root" class="relative min-h-screen bg-black text-white px-4 py-14 overflow-hidden" data-animate="up">
  <!-- Background accents -->
  <div class="pointer-events-none absolute inset-0">
    <div class="absolute -top-40 -left-32 h-96 w-96 rounded-full bg-[#07e776]/15 blur-3xl"></div>
    <div class="absolute -bottom-48 -right-24 h-[28rem] w-[28rem] rounded-full bg-[#07e776]/10 blur-3xl"></div>
    <div class="absolute inset-0 opacity-[0.08] bg-[radial-gradient(ellipse_at_top_right,rgba(7,231,118,0.5),transparent_35%)]"></div>
  </div>

  <div class="relative mx-auto max-w-5xl">
    <!-- Heading -->
    <h1 class="text-center font-extrabold text-2xl sm:text-3xl md:text-4xl leading-tight mb-2">
      Flexible Pricing Plans
    </h1>
    <p class="text-center text-white/80 text-xs sm:text-sm md:text-base mb-10 max-w-lg mx-auto">
      Choose a plan that fits your needs & budget.
    </p>

    <!-- Billing Toggle -->
    <div class="mb-12 flex items-center justify-center gap-3 text-[11px] sm:text-xs select-none">
      <span class="transition opacity-100 peer-checked:opacity-60">Monthly</span>
      <div class="relative inline-flex items-center cursor-pointer">
        <input id="billing-toggle" type="checkbox" class="peer sr-only" />
        <span class="w-12 h-6 rounded-full bg-white/15 ring-1 ring-white/10 transition-colors peer-checked:bg-[#07e776]/20"></span>
        <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow ring-1 ring-white/20 transition-transform duration-300 translate-x-0 peer-checked:translate-x-6"></span>
      </div>
      <span class="flex items-center gap-2 opacity-70 peer-checked:opacity-100">
        Yearly
        <span class="hidden sm:inline-block rounded-full bg-[#07e776]/15 text-[#07e776] px-2 py-0.5 text-[10px] ring-1 ring-[#07e776]/30">
          Save 20%
        </span>
      </span>
    </div>

    <!-- Plans -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($plans as $plan)
        @php
            $features = json_decode($plan->features, true);
            if (!is_array($features)) {
                $features = explode(',', $plan->features);
            }
        @endphp

        <div class="group relative rounded-2xl p-[1px] bg-gradient-to-b from-[#07e776]/40 to-transparent transition hover:from-[#07e776]/70">
          <div class="rounded-2xl bg-black/70 backdrop-blur-xl border border-white/10 p-6 min-h-[440px] flex flex-col shadow-[0_10px_40px_rgba(7,231,118,0.1)] transition-transform duration-300 hover:-translate-y-2">
            
            <h2 class="font-extrabold text-lg mb-3">{{ $plan->name }}</h2>

            <!-- Price -->
            <div class="text-center mb-6">
              <div data-price="monthly">
                <span class="text-[#07e776] font-extrabold text-3xl">${{ $plan->monthly_price }}</span>
                <div class="text-xs font-semibold text-white/70">/ month</div>
              </div>
              @if($plan->yearly_price)
              <div data-price="yearly" class="hidden">
                <span class="text-[#07e776] font-extrabold text-3xl">${{ $plan->yearly_price }}</span>
                <div class="text-xs font-semibold text-white/70">/ year</div>
              </div>
              @endif
            </div>

            <!-- Features -->
            <ul class="space-y-2 text-xs font-semibold">
              @foreach($features as $feature)
              <li class="flex items-center text-[#07e776]">
                <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.5 7.5a1 1 0 01-1.414 0l-3.5-3.5a1 1 0 111.414-1.414L8 11.586l6.793-6.793a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                {{ $feature }}
              </li>
              @endforeach
            </ul>

            <!-- GET STARTED Button -->
            <button 
              onclick="
                @if(Auth::check())
                  window.open('https://wa.me/923256633927?text=Hi%20I%20am%20interested%20in%20your%20services%20{{ $plan->name }}%20plan','_blank');
                @else
                  alert('Please login and verify your email to continue!');
                @endif
              "
              class="mt-auto w-full bg-[#07e776] text-black text-xs font-extrabold rounded-lg px-5 py-2 transition hover:bg-transparent hover:text-[#07e776] border border-[#07e776] shadow-[0_0_24px_rgba(7,231,118,0.25)]"
            >
              GET STARTED
            </button>

          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

