@extends('back-end.dashboard.master')
@section('content')
<main class="admin-main">
    <div class="container-fluid p-4 p-lg-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Campuslar</h1>
                <p class="text-muted mb-0">Campuslar ro‘yxati va statistikasi</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('campuses.create') }}">
                    <button type="button" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>
                        Yangi Campus
                    </button>
                </a>
                <button type="button" class="btn btn-outline-secondary" title="Yangilash"
                    onclick="location.reload();">
                    <i class="bi bi-arrow-clockwise icon-hover"></i>
                </button>
            </div>
        </div>

        <!-- Statistik kartalar -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-lg-6">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-building"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Jami Campuslar</h6>
                                <h3 class="mb-0">{{ $campuses->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($campuses as $campus)
            <div class="col-xl-3 col-lg-6">
                <div class="card stats-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="stats-icon bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-semibold mb-1">{{ $campus->name }}</h6>
                                <p class="text-muted small mb-0">{{ $campus->address }}</p>
                                <small><a href="mailto:{{ $campus->email }}" class="text-success">{{ $campus->email }}</a></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Grafik bo‘lim -->
        <div class="row mb-4">
            <div class="col-md-9">
                <div class="card shadow-sm rounded-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="card-title mb-0 text-primary fw-semibold">
                            Campuslar qo‘shilish grafigi (so‘nggi 1 yil)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="campusGrowthChart"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm rounded-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="card-title mb-0 text-success fw-semibold">
                            Shaharlar bo‘yicha campuslar
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="cityCampusChart"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadval -->
        <div class="card shadow-sm rounded-4">
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Campus nomi</th>
                            <th>Qisqacha ma’lumot</th>
                            <th>Manzil</th>
                            <th>Email</th>
                            <th>Telefon</th>
                            <th>Rasm</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($campuses as $campus)
                        <tr>
                            <td>{{ $campus->id }}</td>
                            <td>{{ $campus->name }}</td>
                            <td>{{ Str::limit(strip_tags($campus->short_info), 60, '...') }}</td>
                            <td>{{ $campus->address }}</td>
                            <td>{{ $campus->email }}</td>
                            <td>{{ $campus->phone }}</td>
                            <td>
                                @if ($campus->image)
                                <img src="{{ asset('storage/' . $campus->image) }}" width="80" class="rounded">
                                @else
                                <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('campuses.edit', $campus->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('campuses.destroy', $campus->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('O‘chirishni tasdiqlaysizmi?')"
                                        class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash3"></i>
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
</main>

<script>
    window.campusChartData = {
        dates: @json($dates),
        campusCounts: @json($campusCounts),
        cities: @json($cities),
        cityCampusCounts: @json($cityCampusCounts)
    };
</script>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="{{ asset('Back-end/assets/larapex/campus/campusChart.js') }}"></script>
@endsection
