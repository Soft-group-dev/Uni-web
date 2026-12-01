@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Events</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Events</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Events Extended Section -->
        <section id="events-extended" class="events-extended section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row">
                    <div class="col-lg-8">
                        <!-- Events List -->
                        <div class="events-list">
                            <!-- Event Item 1 -->
                            @foreach ($events as $event)
                                <div class="event-item position-relative" data-aos="fade-up">
                                    <!-- Category Badge -->
                                    <div class="position-absolute top-0 end-0 m-2 ">
                                        <span class="badge bg-danger ">
                                            {{ $event->category ?? 'Kategoriya yo‘q' }}
                                        </span>
                                    </div>

                                    <div class="event-date">
                                        <span
                                            class="day">{{ \Carbon\Carbon::parse($event->start_time)->format('d') }}</span>
                                        <span
                                            class="month">{{ \Carbon\Carbon::parse($event->start_time)->format('M') }}</span>
                                    </div>

                                    <div class="event-content">
                                        <h3 class="event-title">{{ $event->title }}</h3>

                                        <div class="event-meta">
                                            <span>
                                                <i class="bi bi-clock"></i>
                                                {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} -
                                                {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}
                                            </span>
                                            <span>
                                                <i class="bi bi-geo-alt"></i> {{ $event->address }}
                                            </span>
                                        </div>

                                        <div class="event-about">
                                         {{ strip_tags($event->about) }}
                                        </div>

                                        <p class="event-description">
                                            {{ Str::limit(strip_tags(implode(' | ', json_decode($event->highlights, true) ?? [])), 150) }}
                                        </p>

                                        <a href="{{ route('events.show', $event->id) }}" class="btn-event-details">
                                            Learn More <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach





                        </div><!-- End Events List -->
                    </div>

                    <div class="col-lg-4">
                        <!-- Sidebar -->
                        <div class="events-sidebar">
                            <!-- Search Form -->
                            <div class="sidebar-item search-form" data-aos="fade-up">
                                <h4>Search Events</h4>
                                <form action="{{ route('events.search') }}" method="GET">
                                    <div class="input-group">
                                        <input type="text" name="q" class="form-control" placeholder="Search Events..."   value="{{ request('q') }}">
                                        <button class="btn" type="submit"><i class="bi bi-search"></i></button>
                                    </div>
                                </form>
                            </div><!-- End Search Form -->

                            <div class="sidebar-item categories" data-aos="fade-up" data-aos-delay="100">
                                <h4>Event Categories</h4>
                                <ul class="list-unstyled">
                                    @foreach ($categoryCounts as $category => $count)
                                        <li>
                                            <a href="#">
                                                {{ $category }} <span>({{ $count }})</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>



                            <!-- Event Calendar -->
                            <div class="sidebar-item event-calendar" data-aos="fade-up" data-aos-delay="300">
                                <h4>Event Calendar</h4>
                                <div class="calendar-widget">
                                    <div class="calendar-header">

                                    </div>
                                    <div class="calendar-widget">
                                        <div class="calendar-header">
                                            <h5 id="monthYear"></h5>
                                            <div class="calendar-nav">
                                                <button onclick="prevMonth()" class=" btn btn-outline-danger"><i
                                                        class="bi bi-chevron-left"></i></button>
                                                <button onclick="nextMonth()" class="btn btn-outline-danger"><i
                                                        class="bi bi-chevron-right"></i></button>
                                            </div>
                                        </div>
                                        <table class="calendar-table">
                                            <thead>
                                                <tr>
                                                    <th>S</th>
                                                    <th>M</th>
                                                    <th>T</th>
                                                    <th>W</th>
                                                    <th>T</th>
                                                    <th>F</th>
                                                    <th>S</th>
                                                </tr>
                                            </thead>
                                            <tbody id="calendar-body"></tbody>
                                        </table>
                                    </div>



                                </div>
                            </div><!-- End Event Calendar -->
                        </div><!-- End Sidebar -->
                    </div>
                </div>

            </div>

        </section><!-- /Events Extended Section -->

    </main>
@endsection
