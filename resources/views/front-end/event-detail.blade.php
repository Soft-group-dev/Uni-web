@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Event Details</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Event Details</li>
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
                            <img src="{{ asset('storage/' . $events->image) }}" alt="Event" class="img-fluid rounded">
                        </div>

                        <div class="event-meta mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="meta-item">
                                        <i class="bi bi-calendar-date"></i>
                                        <span>{{ \Carbon\Carbon::parse($events->start_time)->format('m/d/Y') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="meta-item">
                                        <i class="bi bi-clock"></i>
                                        <span>{{ \Carbon\Carbon::parse($events->start_time)->format('h:m') }} -
                                            {{ \Carbon\Carbon::parse($events->end_time)->format('h:m') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="meta-item">
                                        <i class="bi bi-geo-alt"></i>
                                        <span>{{ $events->address }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="event-content" data-aos="fade-up" data-aos-delay="200">
                            <h2>{{ $events->title }}</h2>
                            <p>
                                {{ strip_tags($events->about) }}
                            </p>

                            <h3 class="mt-4">Event Highlights</h3>
                            <ul class="event-highlights">

                                @foreach (json_decode($events->highlights, true) as $item)
                                    <li>
                                        <i class="bi bi-check-circle"></i>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach



                            </ul>





                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="event-sidebar">
                            <div class="sidebar-widget registration-form" data-aos="fade-left" data-aos-delay="200">
                                <h3>Register for this Event</h3>
                                <form action="{{ route('event.registrations.store', $events->id) }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="full_name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address <small>(Majburiy
                                                emas)</small></label>
                                        <input type="email" class="form-control" id="email" name="email">
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="you_are" class="form-label">You are a</label>
                                        <select class="form-select" id="you_are" name="you_are">
                                            <option value="">Select an option</option>
                                            <option value="Student">Student</option>
                                            <option value="Guest">Guest</option>
                                            <option value="Teacher">Teacher</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>

                                    <input type="hidden" name="event_id" value="{{ $events->id }}">

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-register">Register Now</button>
                                    </div>
                                </form>

                            </div>

                            <div class="sidebar-widget organizer-info" data-aos="fade-left" data-aos-delay="300">
                                <h3>Event Organizer</h3>
                                <div class="organizer-details">
                                    <div class="organizer-image">
                                        <img src="{{ asset('storage/' . $events->organizer_image) }}"
                                            class="img-fluid rounded" alt="Organizer">
                                    </div>
                                    <div class="organizer-content">
                                        <h4>{{ $events->organizer_name }}</h4>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            </div>

        </section><!-- /Event Section -->

    </main>
@endsection
