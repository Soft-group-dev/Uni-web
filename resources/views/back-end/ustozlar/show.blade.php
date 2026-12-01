@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">{{ $teacher->name }} | {{ $teacher->role }}</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Ustozlar haqida to'liq malumot</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Event Section -->
        <section id="event" class="event section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row">
                    <div class="col-lg-8">
                        <div class="event-image mb-4" data-aos="fade-up">
                            <img src="{{ asset('storage/' . $teacher->image) }}" alt="Event" class="img-fluid rounded">
                        </div>

                        <div class="event-meta mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="meta-item">
                                        <i class="bi bi-person"></i>
                                        <span>{{ $teacher->role }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="meta-item">
                                        <i class="bi bi-briefcase-fill"></i>

                                        <span>{{ $teacher->specialist }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="meta-item">
                                        <i class="bi bi-mortarboard-fill"></i>
                                        <span>{{ $teacher->teacher_position }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="event-content" data-aos="fade-up" data-aos-delay="200">
                            <h2>{{ $teacher->name }} {{ $teacher->surname }} </h2>
                            <p>
                                {{ strip_tags($teacher->short_content) }} </p>


                        </div>
                    </div>


                </div>

            </div>

        </section><!-- /Event Section -->

    </main>
@endsection
