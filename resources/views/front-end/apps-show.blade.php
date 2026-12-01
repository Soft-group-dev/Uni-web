@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1>Arizalar</h1>
                            <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint
                                voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores.
                                Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{route('home')}}">Home</a></li>
                        <li class="current">Arizalar</li>
                    </ol>
                </div>
            </nav>
        </div>
        <!-- End Page Title -->

        <div class="table-responsive  " style="margin-top: 100px; margin-bottom: 100px;">
          <div class="table-responsive">
    <table class="table table-striped table-hover align-middle shadow-sm rounded">
        <thead class="bg-dark text-white text-center">
            <tr>
                <th>name</th>
                <th>davomat</th>
                <th>yakuniy</th>
                <th>anjuman</th>
                <th>til_daraja</th>
                <th>til_sertifikat</th>
                <th>kompyuter</th>
                <th>faoliyat</th>
                <th>yutuqlar</th>
                <th>odobi</th>
                <th>izoh</th>
                <th>status</th>
                 <th>Grant turi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($applications as $application)
            <tr>
                <td><strong>{{ $application->name }}</strong></td>
                <td>{{ $application->davomat }}</td>
                <td>{{ $application->yakuniy }}</td>
                <td>{{ $application->anjuman }}</td>
                <td>{{ $application->til_daraja }}</td>
                <td>
                    @if ($application->til_sertifikat)
                        <a href="{{ asset('storage/' . $application->til_sertifikat) }}" 
                           target="_blank"
                           class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            Ko‘rish
                        </a>
                    @else
                        <span class="badge bg-secondary">Yuklanmagan</span>
                    @endif
                </td>
                <td>{{ $application->kompyuter }}</td>
                <td>{{ $application->faoliyat }}</td>
                <td>{{ $application->yutuqlar }}</td>
                <td>{{ $application->odobi }}</td>
                <td>{{ $application->izoh ?? '-' }}</td>
                <td>
                   @if($application->status == 'qabul_qilingan')
                                    <span class="badge bg-success">Qabul qilingan</span>
                                @elseif($application->status == 'rad_etilgan')
                                    <span class="badge bg-danger">Rad etilgan</span>
                                @else
                                    <span class="badge bg-warning text-dark">Ko‘rib chiqilmoqda</span>
                                @endif
                </td>
                <td>
                      @if($application->status == 'qabul_qilingan')
                    {{$application->grant_type }}
                @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

        </div>




    </main>
@endsection
