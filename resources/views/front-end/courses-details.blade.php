@extends('front-end.master')
@section('content')
    <!-- Page Title -->
  <div class="page-title" data-aos="fade">
    <div class="heading">
      <div class="container text-center">
        <h1>{{ $course->title }}</h1>
        <p class="mb-0">{{ $course->short_content }}</p>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li class="current">{{ $course->title }}</li>
        </ol>
      </div>
    </nav>
  </div>
  <!-- End Page Title -->

  <!-- Course Details Section -->
  <section id="course-details" class="course-details section">
    <div class="container" data-aos="fade-up">

      <div class="row">
        <!-- Left Side -->
        <div class="col-lg-8">

          <div class="course-header mb-4">
            <div class="course-image mb-3">
              <img src="{{ $course->image ? asset('storage/'.$course->image) : asset('images/default.png') }}"
                   alt="{{ $course->title }}" class="img-fluid rounded">
            </div>
            <div class="course-meta d-flex align-items-center justify-content-between">
              <div class="instructor d-flex align-items-center">
                <img src="{{ asset('storage/'.$course->image) }}"
                     alt="Instructor" class="rounded-circle me-2" width="50" height="50">
                <div>
                  <h6 class="mb-0">{{ $course->teacher_name }}</h6>
                  <small class="text-muted">Ustoz</small>
                </div>
              </div>
              <div class="course-stats d-flex gap-3">
                <span><i class="bi bi-people"></i> {{ $course->student_count }} o‘quvchi</span>
                <span><i class="bi bi-calendar"></i> {{ $course->created_at->format('d M Y') }}</span>
              </div>
            </div>
          </div>

          <div class="course-content">
            <h2 class="fw-bold">Kurs haqida</h2>
            <p>{{ $course->description }}</p>
          </div>

        </div>

        <!-- Right Side -->
        <div class="col-lg-4">
          <div class="course-sidebar p-4 shadow rounded">
            <h4 class="fw-bold">Narxi</h4>
            <div class="price display-6 text-primary mb-3">
              ${{ number_format($course->price, 2) }}
            </div>

            <div class="course-features mb-4">
              <p><i class="bi bi-clock"></i> Davomiyligi: korsatilmagan</p>
              <p><i class="bi bi-trophy"></i> Sertifikat beriladi</p>
              <p><i class="bi bi-phone"></i> Mobil/desktopda ochiladi</p>
            </div>

            
              <a href="{{$course->telegram}}" target="_blank" class="btn btn-primary w-100 rounded-pill">
                Kursga yozilish
              </a>
           
          </div>
        </div>
      </div>

    </div>
  </section>
</main>


  </script>
@endif
@endsection