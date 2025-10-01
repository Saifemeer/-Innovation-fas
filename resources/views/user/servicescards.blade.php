{{-- resources/views/services/index.blade.php --}}

{{-- Services Section --}}
<section id="services" class="services-section" data-animate="up">
    <div class="section-header">
        <h2>Our Premium Services</h2>
        <p>We offer a wide range of digital solutions to help your business thrive in the digital landscape</p>
    </div>

    <div class="services-grid">
        @forelse ($services as $service)
            <div class="service-card">
                <div class="icon-container">
                    @if($service->icon)
                        <i class="{{ $service->icon }}"></i>
                    @else
                        <i class="fas fa-cog"></i>
                    @endif
                </div>

                <h3>{{ $service->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($service->short_description, 120) }}</p>

                {{-- WhatsApp Contact Button --}}
                <a href="https://wa.me/923001234567?text=Hi, I am interested in your service: {{ urlencode($service->title) }}"
                   class="explore-btn whatsapp-btn"
                   target="_blank">
                    Contact on WhatsApp <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        @empty
            <div class="text-center text-muted" style="width:100%;">No services found.</div>
        @endforelse
    </div>
</section>

{{-- Styles --}}
<style>
    .whatsapp-btn {
        background-color: #25D366;
        color: #fff;
        border-radius: 6px;
        padding: 10px 15px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.3s;
        text-decoration: none;
    }

    .whatsapp-btn:hover {
        background-color: #1ebe57;
        text-decoration: none;
        color: #fff;
    }
</style>
