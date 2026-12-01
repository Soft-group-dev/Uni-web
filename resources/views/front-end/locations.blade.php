@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Joylashuv</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Joylashuv</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
              @foreach ($campus as $camp)
    <div class="contact-main-wrapper">

        {{-- Map --}}
        <div class="mt-3">
            <h5>Manzil xaritada:</h5>

            @if ($camp->location_iframe)
                <div class="map-container" >
                    {!! $camp->location_iframe !!}
                </div>
            @else
                <p class="text-muted">Joylashuv qo‘shilmagan.</p>
            @endif
        </div>

        <div class="contact-content">

            <div class="contact-cards-container" data-aos="fade-up" data-aos-delay="300">

                {{-- Name --}}
                <div class="contact-card">
                    <div class="icon-box">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Name</h4>
                        <p>{{ $camp->name }}</p>
                    </div>
                </div>

                {{-- Code --}}
                <div class="contact-card">
                    <div class="icon-box">
                        <i class="bi bi-pen"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Manzil</h4>
                        <p>{{ $camp->address }}</p>
                    </div>
                </div>

                {{-- Dean --}}
                <div class="contact-card">
                    <div class="icon-box">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Email</h4>
                        <p>{{ $camp->email }}</p>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="contact-card">
                    <div class="icon-box">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Call</h4>
                        <p>
                            <a href="tel:{{ $camp->phone }}" 
                               class="phone-link"
                               style="color: #0b2545; text-decoration: none; font-weight: 500;">
                                {{ $camp->phone }}
                            </a>
                        </p>
                    </div>
                </div>


            </div>

            <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                
                <p>{{ strip_tags($camp->short_info) }}</p>
            </div>

        </div>
    </div>
@endforeach

            </div>
        </section><!-- /Contact Section -->

    </main>
    <script>
        document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
            // faqat raqamlarni olish
            let x = e.target.value.replace(/\D/g, '').substring(0, 12);

            // 998 bilan boshlanmasa, qo‘shamiz
            if (!x.startsWith('998')) x = '998' + x;

            // Formatlash
            let formatted = '+998';

            if (x.length > 3) formatted += '-' + x.substring(3, 5);
            if (x.length > 5) formatted += '-' + x.substring(5, 8);
            if (x.length > 8) formatted += '-' + x.substring(8, 10);
            if (x.length > 10) formatted += '-' + x.substring(10, 12);

            e.target.value = formatted;
        });
    </script>
@endsection
