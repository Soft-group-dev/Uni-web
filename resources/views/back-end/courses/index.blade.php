@extends('back-end.dashboard.master')
@section('content')
    <!-- Main Content -->
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Qo'shimcha kurslar</h1>
                    <p class="text-muted mb-0">Welcome back! Here's what's happening.</p>
                </div>
                <div class="d-flex gap-2"> <a href="{{ route('courses.create') }}">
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
                                    <h6 class="mb-0 text-muted">Umumiy Kusrlar</h6>
                                    <h3 class="mb-0">{{ $courses->count() }}</h3>
                                    <small class="text-success">
                                        {{-- <i class="bi bi-arrow-up"></i> +12.5% --}}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @foreach ($courses as $course)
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
                                        <h6 class="mb-0 text-muted"> {{ $course->teacher_name }}</h6>
                                        <h3 class="mb-0 text-muted">{{ $course->title }}</h3>
                                        <h6 class="mb-0 text-muted"><a href=" {{ $course->telegram }}">Contact link</a></h6>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>




            <div class="row  mb-4">
                <!-- Kurslar o‘sish grafigi -->
                <div class="col-md-9">
                    <div class="card shadow-sm rounded-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="card-title mb-0 text-dark fw-semibold">
                                Kurslar o‘sish grafigi (1 yillik malumot)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="coursesGrowthChart"></div>
                        </div>
                    </div>
                </div>

                <!-- O‘qituvchi bo‘yicha kurslar taqsimoti -->
                <div class="col-md-3">
                    <div class="card shadow-sm rounded-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="card-title mb-0 text-dark fw-semibold">
                                O‘qituvchilar bo‘yicha kurslar soni (1 yillik malumot)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="teacherCourseChart"></div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ApexCharts -->
            <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

            <!-- Chart uchun ma’lumotlar -->
            <div id="coursesChartDataStore" 
                data-dates="{{ json_encode($dates) }}"
                data-course-counts="{{ json_encode($courseCounts) }}"
                data-teachers="{{ json_encode($teachers) }}"
                data-teacher-course-counts="{{ json_encode($teacherCourseCounts) }}"
                style="display: none;"></div>
            
            <script>
                const coursesStore = document.getElementById('coursesChartDataStore');
                window.coursesChartData = {
                    dates: JSON.parse(coursesStore.dataset.dates),
                    courseCounts: JSON.parse(coursesStore.dataset.courseCounts),
                    teachers: JSON.parse(coursesStore.dataset.teachers),
                    teacherCourseCounts: JSON.parse(coursesStore.dataset.teacherCourseCounts)
                };
            </script>

            <!-- Custom JS fayl -->
            <script src="{{ asset('Back-end/assets/larapex/courses/coursesChart.js') }}"></script>


            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Teacher name</th>
                        <th>Telegram</th>
                        <th>Name</th>
                        <th>Short content</th>
                        <th>Ma'lumot</th>
                        <th>Rasm</th>
                        <th>Narx</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->teacher_name }}</td>
                            <td>{{ $item->telegram }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->short_content }}</td>
                            <td>{{ Str::limit(strip_tags($item->description), 60, '...') }}</td>

                            <td>
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" width="80">
                                @else
                                    <span>No Image</span>
                                @endif
                            </td>
                            <td>{{ $item->price }}</td>
                            <td>
                                <a href="{{ route('courses.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning"> <i class="bi bi-pencil-square"></i></a>
                                <form action="{{ route('courses.destroy', $item->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('O‘chirishni tasdiqlaysizmi?')"
                                        class="btn btn-sm btn-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </main>
@endsection
