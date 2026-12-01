@extends('back-end.dashboard.master')

@section('content')
    <!-- Main Content -->
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Tadbirlar</h1>
                    <p class="text-muted mb-0">Welcome back! Here's what's happening.</p>
                </div>
                <div class="d-flex gap-2"> <a href="{{ route('events.create') }}">
                        <button type="button" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>
                            New Item
                        </button>
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Refresh data"
                        onclick="location.reload();">
                        <i class="bi bi-arrow-clockwise icon-hover"></i>
                    </button>

                </div>
            </div>

            <!-- Stats Cards with Alpine.js -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-lg-6" x-data="statsCounter(12426, 5)">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-bar-chart"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Umumiy Yangiliklar</h6>
                                    <h3 class="mb-0">23423</h3>
                                    <small class="text-success">
                                        {{-- <i class="bi bi-arrow-up"></i> +12.5% --}}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-megaphone"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">E'lonlar kategoriyasi</h6>
                                    <h3 class="mb-0">1212</h3>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-journal-bookmark"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Akademik kategoriyasi</h6>
                                    <h3 class="mb-0">1,852</h3>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                                        <i class="bi bi-mortarboard"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Talabalar kategoriyasi</h6>
                                    <h3 class="mb-0">2.3s</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Additional Charts Row -->
            <div class="row g-4 mb-4">
                <!-- Tadbirlar o‘sish grafigi -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="card-title mb-0 text-dark fw-semibold">
                                Tadbirlar o‘sish grafigi (1 yillik malumot)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="eventGrowthChart"></div>
                        </div>
                    </div>
                </div>

                <!-- Kategoriyalar taqsimoti -->
                <div class="col-lg-3">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="card-title mb-0 text-dark fw-semibold">
                                Kategoriyalar bo‘yicha tadbirlar soni (1 yillik malumot)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="eventCategoryChart"></div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                window.eventData = {
                    categories: @json($categories),
                    categoryCounts: @json($categoryCounts),
                    dates: @json($dates),
                    dailyCounts: @json($dailyCounts)
                };
            </script>
            <script src="https://cdn.jsdelivr.net/npm/  "></script>
            <script src="{{ asset('Back-end/assets/larapex/events/eventsChart.js') }}"></script>



            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Rasm</th>
                        <th>Sarlavha</th>
                        <th>Sarlavha</th>
                        <th>Boshlanish</th>
                        <th>Tugash</th>
                        <th>Manzil</th>
                        <th>highlights</th>
                        <th>Category</th>
                        <th>Tashkilotchi</th>
                        <th>Tashkilotchi rasmi</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($events as $event)
                        @php
                            $highlights = [];
                            if (isset($event) && is_object($event) && $event->highlights) {
                                $highlights = is_array($event->highlights)
                                    ? $event->highlights
                                    : json_decode($event->highlights, true) ?? [];
                            }
                        @endphp

                        <tr>
                            {{-- Rasm --}}
                            <td>
                                @if (isset($event->image) && $event->image)
                                    <img src="{{ asset('storage/' . $event->image) }}" width="80">
                                @else
                                    -
                                @endif
                            </td>


                            <td>{{ $event->title ?? '-' }}</td>

                            <td>{{ Str::limit(strip_tags($event->about ?? '-'), 60, '...') }}</td>


                            <td>{{ $event->start_time ?? '-' }}</td>


                            <td>{{ $event->end_time ?? '-' }}</td>


                            <td>{{ $event->address ?? '-' }}</td>


                            <td>{{ !empty($highlights) ? implode(' | ', $highlights) : '-' }}</td>


                            <td>{{ $event->category ?? '-' }}</td>


                            <td>{{ $event->organizer_name ?? '-' }}</td>



                            <td>
                                @if (!empty($event->organizer_image))
                                    <img src="{{ asset('storage/' . $event->organizer_image) }}" width="80">
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Amallar --}}
                            <td>
                                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm">Tahrirlash</a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('O‘chirishni tasdiqlaysizmi?')">O'chirish</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>


        </div>
    </main>
@endsection
