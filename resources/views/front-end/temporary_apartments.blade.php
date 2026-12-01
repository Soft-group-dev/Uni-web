@extends('front-end.master')
@section('content')
      <main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Vaqtinchalik xonadonlar</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('home')}}">Home</a></li>
            <li class="current">aqtinVaqtinchalik xonadonlar</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

     <div class="support-services mt-5 pt-3">
                    <h3 class="text-center mb-4">Vaqtinchalik xonadonlar</h3>

                    <div class="container my-5">

                        <div class="row justify-content-start g-4">
                            @foreach ($ttj as $dormitory)
                                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="100">
                                    <div class="card border-0 rounded-4 overflow-hidden h-100 shadow-hover">
                                        <!-- Image Section with Overlay -->
                                        <div class="position-relative overflow-hidden card-img-wrapper">
                                            <img src="{{ asset('storage/' . $dormitory->image) }}" class="card-img-top"
                                                alt="{{ $dormitory->name }}"
                                                style="height: 260px; object-fit: cover; transition: transform 0.5s ease;">

                                            <!-- Gradient Overlay -->
                                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                                style="background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.3) 100%);">
                                            </div>

                                            <!-- Availability Badge -->
                                            <div class="position-absolute top-0 end-0 m-3">
                                                @if ($dormitory->available_slots > 0)
                                                    <span class="badge bg-success shadow-sm px-3 py-2 rounded-pill">
                                                        <i class="bi bi-check-circle-fill me-1"></i>
                                                        Bo'sh joy bor
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger shadow-sm px-3 py-2 rounded-pill">
                                                        <i class="bi bi-x-circle-fill me-1"></i>
                                                        To'liq band
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Quick Info Badge -->
                                            <div class="position-absolute bottom-0 start-0 m-3">
                                                <span class="badge bg-white text-dark shadow-sm px-3 py-2">
                                                    <i class="bi bi-building text-danger me-1"></i>
                                                  {{$dormitory->category}}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="card-body p-4">
                                            <!-- Title -->
                                            <h5 class="card-title fw-bold text-dark mb-3" style="font-size: 1.25rem;">
                                                {{ $dormitory->name }}
                                            </h5>

                                            <!-- Address -->
                                            <p class="text-muted mb-3 d-flex align-items-start">
                                                <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>
                                                <span>{{ $dormitory->address }}</span>
                                            </p>

                                            <!-- Info Grid -->
                                            <div class="row g-3 mt-2">
                                                <!-- Capacity -->
                                                <div class="col-6">
                                                    <div class="info-box bg-light rounded-3 p-3 text-center h-100">
                                                        <i class="bi bi-people-fill text-primary fs-4 mb-2 d-block"></i>
                                                        <div class="fw-bold text-dark mb-1">{{ $dormitory->capacity }}
                                                        </div>
                                                        <p>Umumiy sig'im</p>
                                                    </div>
                                                </div>

                                                <!-- Available Slots -->
                                                <div class="col-6">
                                                    <div class="info-box bg-light rounded-3 p-3 text-center h-100">
                                                        <i class="bi bi-door-open-fill text-success fs-4 mb-2 d-block"></i>
                                                        <div class="fw-bold text-dark mb-1">
                                                            {{ $dormitory->available_slots }}</div>
                                                        <p>Bo'sh o'rin</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Progress Bar -->
                                            <div class="mt-3">
                                                @php
                                                    $occupancyRate =
                                                        $dormitory->capacity > 0
                                                            ? (($dormitory->capacity - $dormitory->available_slots) /
                                                                    $dormitory->capacity) *
                                                                100
                                                            : 0;
                                                @endphp
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <small class="text-muted">Band etilgan</small>
                                                    <small
                                                        class="fw-bold text-dark">{{ number_format($occupancyRate, 0) }}%</small>
                                                </div>
                                                <div class="progress" style="height: 8px; border-radius: 10px;">
                                                    <div class="progress-bar bg-gradient" role="progressbar"
                                                        style="width: {{ $occupancyRate }}%; background: linear-gradient(90deg, #dc3545 0%, #c82333 100%);"
                                                        aria-valuenow="{{ $occupancyRate }}" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Card Footer -->
                                        <div class="card-footer bg-white border-0 p-4 pt-0">
                                            <div class="d-grid gap-2">
                                                <button class="btn btn-danger btn-lg rounded-pill shadow-sm apply-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#dormitoryModal{{ $dormitory->id }}"
                                                    @if ($dormitory->available_slots == 0) disabled @endif>
                                                    <i class="bi bi-file-earmark-text-fill me-2"></i>
                                                    @if ($dormitory->available_slots > 0)
                                                        Ariza topshirish
                                                    @else
                                                        Joy yo'q
                                                    @endif
                                                </button>
                                            </div>

                                            <!-- Quick Stats -->
                                            <div
                                                class="mt-3 d-flex justify-content-around align-items-center pt-3 border-top">

                                                <div class="text-center">
                                                    <i class="bi bi-wifi text-primary"></i>
                                                    <p class="d-block text-muted mt-1">Wi-Fi</p>
                                                </div>
                                                <div class="text-center">
                                                    <i class="bi bi-shield-check text-success"></i>
                                                    <p class="d-block text-muted mt-1">Xavfsiz</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                                <div class="modal fade" id="dormitoryModal{{ $dormitory->id }}" tabindex="-1"
                                    aria-labelledby="dormitoryModalLabel{{ $dormitory->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content border-0 shadow-lg">

                                            <!-- Modal Header with Image Background -->
                                            <div class="modal-header border-0 position-relative p-0"
                                                style="height: 200px; overflow: hidden;">
                                                <img src="{{ asset('storage/' . $dormitory->image) }}"
                                                    alt="{{ $dormitory->name }}" class="w-100 h-100"
                                                    style="object-fit: cover; filter: brightness(0.7);">

                                                <!-- Overlay -->
                                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                                    style="background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);">
                                                </div>

                                                <!-- Title -->
                                                <div class="position-absolute bottom-0 start-0 w-100 p-4">
                                                    <h3 class="modal-title fw-bold text-white mb-2"
                                                        id="dormitoryModalLabel{{ $dormitory->id }}">
                                                        <i class="bi bi-building text-warning me-2"></i>
                                                        {{ $dormitory->name }}
                                                    </h3>
                                                    <p class="text-white-50 mb-0">
                                                        <i class="bi bi-geo-alt-fill me-1"></i>
                                                        {{ $dormitory->address }}
                                                    </p>
                                                </div>

                                                <!-- Close Button -->
                                                <button type="button"
                                                    class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                                                    data-bs-dismiss="modal" aria-label="Yopish"></button>
                                            </div>

                                            <div class="modal-body p-4">
                                                <!-- Stats Cards -->
                                                <div class="row g-3 mb-4">
                                                    <div class="col-md-4">
                                                        <div class="card border-0 bg-primary bg-opacity-10 h-100">
                                                            <div class="card-body text-center">
                                                                <i class="bi bi-people-fill text-primary fs-2 mb-2"></i>
                                                                <h4 class="fw-bold text-primary mb-1">
                                                                    {{ $dormitory->capacity }}</h4>
                                                                <p class="text-muted small mb-0">Umumiy sig'im</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card border-0 bg-success bg-opacity-10 h-100">
                                                            <div class="card-body text-center">
                                                                <i
                                                                    class="bi bi-check-circle-fill text-success fs-2 mb-2"></i>
                                                                <h4 class="fw-bold text-success mb-1">
                                                                    {{ $dormitory->available_slots }}</h4>
                                                                <p class="text-muted small mb-0">Bo'sh o'rinlar</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card border-0 bg-warning bg-opacity-10 h-100">
                                                            <div class="card-body text-center">
                                                                <i class="bi bi-graph-up-arrow text-warning fs-2 mb-2"></i>
                                                                <h4 class="fw-bold text-warning mb-1">
                                                                    {{ number_format((($dormitory->capacity - $dormitory->available_slots) / $dormitory->capacity) * 100, 0) }}%
                                                                </h4>
                                                                <p class="text-muted small mb-0">Band etilgan</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Dormitory Rules -->
                                                <div class="card border-0 bg-light mb-4">
                                                    <div class="card-body">
                                                        <h6 class="fw-bold text-dark mb-3">
                                                            <i class="bi bi-shield-check text-info me-2"></i>
                                                            Yotoqxona qoidalari
                                                        </h6>
                                                        <div class="text-muted" style="line-height: 1.8;">
                                                            {{ strip_tags($dormitory->rules) }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Application Form -->
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <h5 class="fw-bold text-dark mb-4">

                                                            Ariza shakli
                                                        </h5>

                                                        <form action="{{ route('applications.store', $dormitory->id) }}"
                                                            method="POST" class="needs-validation" novalidate>
                                                            @csrf
                                                            <input type="hidden" name="dormitory_id"
                                                                value="{{ $dormitory->id }}">

                                                            <div class="row g-4">
                                                                <!-- Name -->
                                                                <div class="col-md-6">
                                                                    <label for="name{{ $dormitory->id }}"
                                                                        class="form-label fw-semibold">

                                                                        Ism va Familiya
                                                                    </label>
                                                                    <input type="text"
                                                                        class="form-control form-control-lg border-2"
                                                                        id="name{{ $dormitory->id }}" name="name"
                                                                        placeholder="Ismingizni kiriting" required>
                                                                    <div class="invalid-feedback">
                                                                        Iltimos, ismingizni kiriting
                                                                    </div>
                                                                </div>

                                                                <!-- Faculty -->
                                                                <div class="col-md-6">
                                                                    <label for="faculty{{ $dormitory->id }}"
                                                                        class="form-label fw-semibold">

                                                                        Yo'nalish
                                                                    </label>
                                                                    <input type="text"
                                                                        class="form-control form-control-lg border-2"
                                                                        id="faculty{{ $dormitory->id }}" name="faculty"
                                                                        placeholder="Masalan: Dasturiy injiniring"
                                                                        required>
                                                                    <div class="invalid-feedback">
                                                                        Iltimos, yo'nalishingizni kiriting
                                                                    </div>
                                                                </div>

                                                                <!-- Course -->
                                                                <div class="col-md-6">
                                                                    <label for="course{{ $dormitory->id }}"
                                                                        class="form-label fw-semibold">

                                                                        Kurs / Guruh
                                                                    </label>
                                                                    <input type="text"
                                                                        class="form-control form-control-lg border-2"
                                                                        id="course{{ $dormitory->id }}" name="course"
                                                                        placeholder="Masalan: 24-02" required>
                                                                    <div class="invalid-feedback">
                                                                        Iltimos, kurs/guruhingizni kiriting
                                                                    </div>
                                                                </div>

                                                                <!-- Phone -->
                                                                <div class="col-md-6">
                                                                    <label for="phone{{ $dormitory->id }}"
                                                                        class="form-label fw-semibold">

                                                                        Telefon raqami
                                                                    </label>
                                                                    <input type="tel"
                                                                        class="form-control form-control-lg border-2"
                                                                        id="phone{{ $dormitory->id }}" name="phone"
                                                                        placeholder="+998 90 123 45 67"
                                                                        pattern="[+]998[0-9]{9}" required>
                                                                    <div class="invalid-feedback">
                                                                        Iltimos, to'g'ri telefon raqam kiriting
                                                                    </div>
                                                                </div>

                                                                <!-- Passport -->
                                                                <div class="col-md-12">
                                                                    <label for="passport_number{{ $dormitory->id }}"
                                                                        class="form-label fw-semibold">

                                                                        Passport raqami
                                                                    </label>
                                                                    <input type="text"
                                                                        class="form-control form-control-lg border-2"
                                                                        id="passport_number{{ $dormitory->id }}"
                                                                        name="passport_number" placeholder="AB1234567"
                                                                        pattern="[A-Z]{2}[0-9]{7}" required>
                                                                    <div class="invalid-feedback">
                                                                        Iltimos, to'g'ri passport raqam kiriting (AB1234567)
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Terms Checkbox -->
                                                            <div class="form-check mt-4">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="terms{{ $dormitory->id }}" required>
                                                                <label class="form-check-label text-muted"
                                                                    for="terms{{ $dormitory->id }}">
                                                                    Men yotoqxona qoidalari bilan tanishdim va roziman
                                                                </label>
                                                                <div class="invalid-feedback">
                                                                    Davom etish uchun qoidalarni qabul qiling
                                                                </div>
                                                            </div>

                                                            <!-- Submit Button -->
                                                            <div class="mt-4">
                                                                <button type="submit"
                                                                    class="btn btn-danger btn-lg w-100 rounded-pill shadow-sm">
                                                                    Ariza topshirish
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal Footer -->
                                            <div class="modal-footer border-0 bg-light">
                                                <div class="w-100 d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        <i class="bi bi-calendar-check me-1"></i>
                                                        Yaratilgan: {{ $dormitory->created_at->format('d.m.Y') }}
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="bi bi-clock-history me-1"></i>
                                                        Yangilangan: {{ $dormitory->updated_at->format('d.m.Y') }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- END MODAL -->
                            @endforeach
                        </div>
                    </div>

                </div>

  </main>
@endsection