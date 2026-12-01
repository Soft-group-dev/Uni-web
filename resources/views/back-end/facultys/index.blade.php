@extends('back-end.dashboard.master')

@section('content')
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Fakultetlar</h1>
                    <p class="text-muted mb-0">Barcha fakultetlarni ko‘ring va boshqaring</p>
                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('facultys.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>
                        Yangi Fakultet
                    </a>

                    <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">

                        <i class="bi bi-arrow-clockwise"></i>

                    </button>

                </div>
            </div>


            <!-- Stats Cards -->
            <div class="row g-4 mb-4">

                <!-- Total Faculties -->
                <div class="col-xl-3 col-lg-6">
                    <div class="card stats-card">
                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div class="flex-shrink-0">
                                    <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-mortarboard"></i>
                                    </div>
                                </div>

                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Umumiy Fakultetlar</h6>
                                    <h3 class="mb-0">{{ $faculties->total() }}</h3>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>



            <!-- Charts -->
            <div class="row g-4 mb-4">

                <div class="col-lg-6">

                    <div class="card">

                        <div class="card-header">
                            <h5 class="mb-0">Fakultetlar statistikasi</h5>
                        </div>

                        <div class="card-body">
                            <canvas id="facultyChart" height="200"></canvas>
                        </div>

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="card">

                        <div class="card-header">
                            <h5 class="mb-0">Fakultetlar ulushi</h5>
                        </div>

                        <div class="card-body">
                            <canvas id="facultyPieChart" height="200"></canvas>
                        </div>

                    </div>

                </div>

            </div>



            <!-- Faculties Table -->
            <div class="card">

                <div class="card-header">
                    <h5 class="mb-0">Fakultetlar ro'yxati</h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover table-bordered mb-0">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Kod</th>
                                    <th>Dekan</th>
                                    <th>Telefon</th>
                                    <th>Email</th>
                                    <th width="120">Amallar</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($faculties as $faculty)
                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $faculty->name }}</td>

                                        <td>{{ $faculty->code }}</td>

                                        <td>{{ $faculty->dean_name }}</td>

                                        <td>{{ $faculty->phone ?? '-' }}</td>

                                        <td>{{ $faculty->email ?? '-' }}</td>

                                        <td>

                                            <a href="{{ route('facultys.edit', $faculty->id) }}"
                                                class="btn btn-sm btn-warning">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <form action="{{ route('facultys.destroy', $faculty->id) }}" method="POST"
                                                class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('O‘chirishni tasdiqlaysizmi?')">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>



            <!-- Pagination -->
            <div class="mt-4">
                {{ $faculties->links() }}
            </div>


        </div>
    </main>



    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const facultyNames = @json($faculties->pluck('name'));
        const facultyIds = @json($faculties->pluck('id'));


        // Bar Chart
        new Chart(document.getElementById('facultyChart'), {

            type: 'bar',

            data: {

                labels: facultyNames,

                datasets: [{
                    label: 'Fakultetlar',
                    data: facultyIds,
                    borderWidth: 1
                }]

            },

            options: {

                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }

            }

        });



        // Pie Chart
        new Chart(document.getElementById('facultyPieChart'), {

            type: 'radialBar',

            data: {

                labels: facultyNames,

                datasets: [{
                    data: facultyIds
                }]

            },

            options: {
                responsive: true
            }

        });
    </script>
@endsection
