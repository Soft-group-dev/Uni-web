 @extends('back-end.dashboard.master')
 @section('content')
     <main class="admin-main">
         <div class="container-fluid ">
             <!-- Page Header -->
             <div class="d-flex justify-content-between align-items-center mb-4">
                 <div>
                     <h1 class="h3 mb-0">Dashboard</h1>
                     <p class="text-muted mb-0">Welcome back! Here's what's happening.</p>
                 </div>
                 <div class="d-flex gap-2">
                     <a href="{{ route('dormitory.create') }}">
                         <button type="button" class="btn btn-primary">
                             <i class="bi bi-plus-lg me-2"></i>
                             New Item
                         </button>
                     </a>
                     <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Refresh data">
                         <i class="bi bi-arrow-clockwise icon-hover"></i>
                     </button>
                     <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Export data">
                         <i class="bi bi-download icon-hover"></i>
                     </button>
                     <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Settings">
                         <i class="bi bi-gear icon-hover"></i>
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
                                         <i class="bi bi-people"></i>
                                     </div>
                                 </div>
                                 <div class="flex-grow-1 ms-3">
                                     <h6 class="mb-0 text-muted">Total Users</h6>
                                     <h3 class="mb-0"></h3>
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
                                         <i class="bi bi-graph-up"></i>
                                     </div>
                                 </div>
                                 <div class="flex-grow-1 ms-3">
                                     <h6 class="mb-0 text-muted">Ustozlar</h6>
                                     <h3 class="mb-0"></h3>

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
                                         <i class="bi bi-bag-check"></i>
                                     </div>
                                 </div>
                                 <div class="flex-grow-1 ms-3">
                                     <h6 class="mb-0 text-muted">Orders</h6>
                                     <h3 class="mb-0">1,852</h3>
                                     <small class="text-danger">
                                         <i class="bi bi-arrow-down"></i> -2.1%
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
                                     <div class="stats-icon bg-info bg-opacity-10 text-info">
                                         <i class="bi bi-clock-history"></i>
                                     </div>
                                 </div>
                                 <div class="flex-grow-1 ms-3">
                                     <h6 class="mb-0 text-muted">Avg. Response</h6>
                                     <h3 class="mb-0">2.3s</h3>
                                     <small class="text-success">
                                         <i class="bi bi-arrow-up"></i> +5.4%
                                     </small>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>


         <!-- Additional Charts Row -->
         <div class="row mb-4 mt-5">
             <!-- 1. TTJdagi talabalar o‘sishi -->
             <div class="col-md-9">
                 <div class="card shadow-sm rounded-4">
                     <div class="card-header bg-white border-0">
                         <h5 class="card-title mb-0 text-dark fw-semibold">TTJdagi talabalar o‘sishi (1 yillik malumot)</h5>
                     </div>
                     <div class="card-body">
                         <div id="dormitoryGrowthChart"></div>
                     </div>
                 </div>
             </div>

             <!-- 2. Har bir TTJda nechta talaba bor -->
             <div class="col-md-3">
                 <div class="card shadow-sm rounded-4">
                     <div class="card-header bg-white border-0">
                         <h5 class="card-title mb-0 text-dark fw-semibold">Har bir TTJdagi talabalar soni (1 yillik malumot)</h5>
                     </div>
                     <div class="card-body">
                         <div id="dormitoryDistributionChart"></div>
                     </div>
                 </div>
             </div>
         </div>


         <div class="container-fluid mt-4">
             <div class="row">
                 <div class="col-12">
                     <div class="card shadow">
                         <div class="card-body">
                             <table class="table table-bordered table-hover align-middle text-center">
                                 <thead class="table-light">
                                     <h5 class="fw-bold">Talabalar Turar Joylari</h5>
                                     <tr>
                                         <th>#</th>
                                         <th>Rasm</th>
                                         <th>Nomi</th>
                                         <th>Qoidalar</th>
                                         <th>Manzil</th>
                                         <th>Sig‘imi</th>
                                         <th>Bo‘sh joylar</th>
                                         <th>Amallar</th>
                                     </tr>
                                 </thead>

                                 <tbody>
                                     @foreach ($dormitories as $index => $dormitory)
                                         <tr>
                                             <td>{{ $index + 1 }}</td>

                                             <td>
                                                 @if ($dormitory->image)
                                                     <img src="{{ asset('storage/' . $dormitory->image) }}" width="70"
                                                         class="rounded">
                                                 @else
                                                     <span class="text-muted">Rasm yo‘q</span>
                                                 @endif
                                             </td>

                                             <td class="fw-semibold">{{ $dormitory->name }}</td>

                                             <td>{{ Str::limit(strip_tags($dormitory->rules ?? '-'), 60, '...') }}</td>

                                             <td>{{ $dormitory->address }}</td>

                                             <td>{{ $dormitory->capacity }}</td>

                                             <td>
                                                 <span class="badge bg-success">{{ $dormitory->available_slots }}</span>
                                             </td>

                                             <td>
                                                 <a href="{{ route('dormitory.edit', $dormitory->id) }}"
                                                     class="btn btn-sm btn-warning">
                                                     <i class="bi bi-pencil-square"></i>
                                                 </a>

                                                 <form action="{{ route('dormitory.destroy', $dormitory->id) }}"
                                                     method="POST" class="d-inline">
                                                     @csrf
                                                     @method('DELETE')
                                                     <button class="btn btn-sm btn-danger"
                                                         onclick="return confirm('O‘chirishni tasdiqlaysizmi?')">
                                                         <i class="bi bi-trash3"></i>
                                                     </button>
                                                 </form>
                                             </td>
                                         </tr>
                                     @endforeach

                                     @if ($dormitories->isEmpty())
                                         <tr>
                                             <td colspan="8" class="text-muted">Hech qanday TTJ mavjud emas.</td>
                                         </tr>
                                     @endif
                                 </tbody>

                             </table>
                         </div>
                     </div>

                 </div>
             </div>
         </div>





         <!-- ApexCharts -->
         <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

         <div id="dormitoryChartDataStore" data-months="{{ json_encode($months) }}"
             data-growth-counts="{{ json_encode($growthCounts) }}"
             data-dormitory-names="{{ json_encode($dormitoryNames) }}"
             data-dormitory-student-counts="{{ json_encode($dormitoryStudentCounts) }}" style="display: none;"></div>

         <script>
             const dormStore = document.getElementById('dormitoryChartDataStore');
             window.dashboardData = {
                 months: JSON.parse(dormStore.dataset.months),
                 growthCounts: JSON.parse(dormStore.dataset.growthCounts),
                 dormitoryNames: JSON.parse(dormStore.dataset.dormitoryNames),
                 dormitoryStudentCounts: JSON.parse(dormStore.dataset.dormitoryStudentCounts)
             };
         </script>

         <script src="{{ asset('Back-end/assets/larapex/dormitory/dormitory-chart.js') }}"></script>
     </main>
 @endsection
