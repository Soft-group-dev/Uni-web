@extends('back-end.dashboard.master')

@section('content')
    <!-- Main Content -->
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <p class="text-muted mb-0">Welcome back! Here's what's happening.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('ustoz.create') }}">
                        <button type="button" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>
                            New Item
                        </button>
                    </a>
                    <button type="button" class="btn btn-outline-secondary" onclick="location.reload();"
                        data-bs-toggle="tooltip" title="Refresh data">
                        <i class="bi bi-arrow-clockwise icon-hover"></i>
                    </button>

                </div>
            </div>

            <!-- Stats Cards with Alpine.js -->
            <div class="row g-4 mb-4">

                @foreach ($stats as $stat)
                    <div class="col-xl-3 col-lg-6">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-people"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 text-muted">{{ $stat['label'] }}</h6>
                                        <h3 class="mb-0">{{ $stat['count'] }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach




            </div>



        </div>


        <!-- Additional Charts Row -->

        <div class="row g-4 mb-4">
            <!-- 2. Teacher Growth (Column Chart) -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 text-dark fw-semibold">Ustozlar o‘sish dinamikasi (1 yillik malumot)</h5>
                    </div>
                    <div class="card-body">
                        <div id="teacherGrowthChart"></div>
                    </div>
                </div>
            </div>
            <!-- 1. Teacher Positions Pie Chart -->
            <div class="col-lg-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 text-dark fw-semibold">Ustozlar darajalari bo‘yicha taqsimot (1 yillik malumot)</h5>
                    </div>
                    <div class="card-body">
                        <div id="teacherPositionChart"></div>
                    </div>
                </div>
            </div>


        </div>


        <!-- Chart uchun ma’lumotlar -->
        <div id="teacherChartDataStore" 
            data-labels="{{ json_encode($labels) }}"
            data-values="{{ json_encode($values) }}"
            data-months="{{ json_encode($months) }}"
            data-monthly-counts="{{ json_encode($monthlyCounts) }}"
            style="display: none;"></div>

        <!-- ApexCharts -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            const teacherStore = document.getElementById('teacherChartDataStore');
            window.teacherChartData = {
                labels: JSON.parse(teacherStore.dataset.labels),
                values: JSON.parse(teacherStore.dataset.values),
                months: JSON.parse(teacherStore.dataset.months),
                monthlyCounts: JSON.parse(teacherStore.dataset.monthlyCounts),
            };
        </script>

        <script src="{{ asset('Back-end/assets/larapex/teachers/teacherPositionChart.js') }}"></script>

        <!-- New Widgets Row -->
        <div class="row g-4 mb-4">
            <!-- Recent Orders -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Ustozlar jadvali</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Ismi Familyasi</th>
                                        <th>Tug'ilgan yili</th>
                                        <th>Mutaxassislik fani</th>
                                        <th>Lavozimi</th>
                                        <th>Darajasi</th>
                                        <th>Qisqa ma'lumot</th>
                                        <th>Rasm</th>
                                        <th>Amallar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ustozlar as $ustoz)
                                        <tr>
                                            <td>{{ $ustoz->name }} {{ $ustoz->surname }}</td>
                                            <td>{{ $ustoz->birthday }}</td>
                                            <td>{{ $ustoz->specialist }}</td>
                                            <td>{{ $ustoz->role }}</td>
                                            <td>{{ $ustoz->teacher_position }}</td>
                                            <td>{{ Str::limit(strip_tags($ustoz->short_content), 60, '...') }}</td>
                                            <td><img src="{{ asset('storage/' . $ustoz->image) }}"
                                                    alt="{{ $ustoz->name }}" width="84" height="84"
                                                    style="border-radius: 50px;"></td>
                                            <td><a href="{{ route('ustoz.edit', $ustoz) }}"
                                                    class="btn btn-primary btn-sm">Tahrirlash</a>
                                                <form action="{{ route('ustoz.destroy', $ustoz) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('O‘chirishni tasdiqlaysizmi?')"
                                                        class="btn btn-danger btn-sm">O‘chirish</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
