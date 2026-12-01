@extends('back-end.dashboard.master')


@section('content')
    <!-- Main Content -->
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Yangiliklar index</h1>
                    <p class="text-muted mb-0">Welcome back! Here's what's happening.</p>
                </div>
                <div class="d-flex gap-2"> <a href="{{ route('news.create') }}">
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
                                    <h3 class="mb-0">{{ $totalCategory }}</h3>
                                    <small class="text-success">
                                        {{-- <i class="bi bi-arrow-up"></i> +12.5% --}}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @foreach ($categories as $index => $category)
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card stats-card shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="stats-icon bg-success bg-opacity-10 text-success rounded-circle p-3">
                                            <i class="bi bi-megaphone fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 text-muted">{{ $category }}</h6>
                                        <h3 class="mb-0 fw-bold">{{ $categoryCounts[$index] }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach




            </div>



            <!-- Additional Charts Row -->
            <div class="row g-4 mb-4">
                <!-- So‘nggi 7 kunlik o‘sish chart -->
                <div class="col-lg-9">
                    <div class="card shadow-sm rounded-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="card-title mb-0 text-dark fw-semibold">
                                Yangiliklar o‘sish grafigi (1 yillik malumot)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="userGrowth"></div>
                        </div>
                    </div>
                </div>
                <!-- Yangiliklar kategoriyasi chart -->
                <div class="col-lg-3">
                    <div class="card shadow-sm rounded-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="card-title mb-0 text-dark fw-semibold">
                                Kategoriyalar bo‘yicha yangiliklar (1 yillik malumot)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="newsChart"></div>
                        </div>
                    </div>
                </div>

            </div>



            <!-- ApexCharts -->
            <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

            <!-- Custom JS fayllar -->
            <div id="newsChartDataStore" 
                data-categories="{{ json_encode($categories) }}"
                data-category-counts="{{ json_encode($categoryCounts) }}"
                data-dates="{{ json_encode($dates) }}"
                data-counts="{{ json_encode($counts) }}"
                style="display: none;"></div>

            <script>
                const newsStore = document.getElementById('newsChartDataStore');
                window.chartData = {
                    categories: JSON.parse(newsStore.dataset.categories),
                    categoryCounts: JSON.parse(newsStore.dataset.categoryCounts),
                    dates: JSON.parse(newsStore.dataset.dates),
                    counts: JSON.parse(newsStore.dataset.counts)
                };
            </script>

            <script src="{{ asset('Back-end/assets/larapex/news/newsChart.js') }}"></script>
            <script src="{{ asset('Back-end/assets/larapex/news/newsgrowthChart.js') }}"></script>



            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sarlavha</th>
                        <th>Kategoriya</th>
                        <th>Rasm</th>
                        <th>Muallif</th>
                        <th>Qisqa ma'lumot</th>
                        <th>Ma'lumot</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($news as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->category }}</td>
                            <td>
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" width="80">
                                @else
                                    <span>No Image</span>
                                @endif
                            </td>
                            <td>{{ $item->user->name ?? 'Noma’lum' }}</td>
                            <td>{{ $item->short_content }}</td>
                            <td>{{ Str::limit(strip_tags($item->content), 60, '...') }}</td>

                            <td>
                                <a href="{{ route('news.edit', $item->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>
                                <form action="{{ route('news.destroy', $item->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('O‘chirishni tasdiqlaysizmi?')"
                                        class="btn btn-sm btn-danger">O‘chirish</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </main>
@endsection
