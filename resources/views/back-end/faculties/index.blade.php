@extends('back-end.dashboard.master')
@section('content')
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <p class="text-muted mb-0">Welcome back! Here's what's happening.</p>
                </div>
                <div class="d-flex gap-2"> <a href="{{ route('faculties.create') }}">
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
                                    <h3 class="mb-0">{{ $totalStudents }}</h3>
                                    <small class="text-success">
                                        {{-- <i class="bi bi-arrow-up"></i> +12.5% --}}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @foreach ($faculties as $faculty)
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
                                        <h6 class="mb-0 text-muted">{{ $faculty->title }}</h6>
                                        <h3 class="mb-0">Talabalar - {{ $faculty->students }}</h3>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0 text-dark fw-semibold">Yo‘nalishlar o‘sish dinamikasi (1 yillik malumot)</h5>
                        </div>
                        <div class="card-body">
                            <div id="facultyGrowthChart"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0 text-dark fw-semibold">Yo‘nalishlar (1 yillik malumot)</h5>
                        </div>
                        <div class="card-body">
                            <div id="facultyDegreeChart"></div>
                        </div>
                    </div>
                </div>


            </div>

            <!-- ApexCharts -->
            <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

            <script>
                window.facultyChartData = {
                    labels: @json($facultyCounts->keys()),
                    values: @json($facultyCounts->values()),
                    months: @json($months),
                    monthlyCounts: @json($monthlyCounts),
                };
            </script>

            <script src="Back-end/assets/larapex/majors/facultyChartData.js"></script>


            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nomi</th>
                        <th>Narxi</th>
                        <th>Davomiyligi</th>
                        <th>Degree</th>
                        <th>Qisqa ma'lumot</th>
                        <th>students</th>
                        <th>qabul link</th>
                        <th>Rasm</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($faculties as $faculty)
                        <tr>
                            <td>{{ $faculty->title }}</td>
                            <td>{{ $faculty->price }} so‘m</td>
                            <td>{{ $faculty->duration }} yil</td>
                            <td>{{ $faculty->degree }} </td>
                            <td>{{ Str::limit(strip_tags($faculty->short_content), 60, '...') }}</td>
                            <td>{{ $faculty->students }} </td>
                            <td>{{ $faculty->qabul_link }} </td>
                            <td>
                                @if ($faculty->image)
                                    <img src="{{ asset('storage/' . $faculty->image) }}" width="80">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('faculties.edit', $faculty->id) }}" class="btn btn-primary btn-sm">
                                    Tahrirlash
                                </a>
                                <form action="{{ route('faculties.destroy', $faculty->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('O‘chirishni tasdiqlaysizmi?')"
                                        class="btn btn-danger btn-sm">
                                        O‘chirish
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </main>

    {{-- SweetAlert uchun umumiy kod --}}
@endsection
