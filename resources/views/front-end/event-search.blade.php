@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Event search</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Event search</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

            @if ($events->count())
                <div class="container">
                    <div class="row g-4">
                        @foreach ($events as $event)
                            <div class="col-lg-4 col-md-6" data-aos="zoom-in">
                                <div class="card h-100 shadow-sm">
                                    <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top"
                                        alt="{{ $event->title }}">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $event->title }}</h5>
                                        <p class="card-text">{{ strip_tags($event->about) }}</p>
                                        <p class="text-muted mb-1">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($event->start_time)->format('d M Y H:i') }}
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class="bi bi-geo-alt"></i> {{ $event->address }}
                                        </p>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between align-items-center">
                                        <a href="{{ route('events.show',$event->id) }}" class="btn btn-primary btn-sm">Register Now</a>
                                        
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="text-muted">Hech qanday event topilmadi.</p>
            @endif


        </section><!-- /Starter Section Section -->

    </main>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
@endsection
