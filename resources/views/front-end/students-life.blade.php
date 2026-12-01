@extends('front-end.master')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Student Life</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Students Life</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Students Life Section -->
        <section id="students-life" class="students-life section">

            <div class="container">

                <div class="row">
                    <div class="col-lg-6 d-flex align-items-center" data-aos="fade-right">
                        <img src="{{ asset('Front-end/assets/img/education/campus-1.webp') }}" class="rounded img-fluid"
                            alt="Campus Life">
                    </div>
                    <div class="col-lg-6" data-aos="fade-left">
                        <div class="student-life-intro">
                            <h3>Vibrant Campus Experience</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce varius felis nec sem viverra,
                                nec tincidunt felis mollis. Sed consectetur, est vel tincidunt imperdiet, magna urna
                                bibendum magna, non fringilla dolor nunc non felis.</p>
                            <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus
                                vel augue laoreet rutrum faucibus dolor auctor. Aenean lacinia bibendum nulla sed
                                consectetur.</p>
                            <div class="mt-4">
                                <a href="#" class="btn btn-outline-danger">Explore Campus</a>
                            </div>
                        </div>
                    </div>
                </div>






                <div class="pt-4 mt-5 student-organizations">
                    <h3 class="mb-4 text-center">Student Organizations &amp; Clubs</h3>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="organization-card">
                                <div class="icon-box">
                                    <i class="bi bi-gem"></i>
                                </div>
                                <h5>Talabalar premium klubi</h5>
                                <p>Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor. Duis mollis,
                                    est
                                    non commodo luctus.</p>
                                <span class="badge">15+ Groups</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="organization-card">
                                <div class="icon-box">
                                    <i class="bi bi-globe-americas"></i>
                                </div>
                                <h5>Til va xunarmandchilik kurslari</h5>
                                <p>Nullam quis risus eget urna mollis ornare vel eu leo. Cum sociis natoque penatibus et
                                    magnis dis parturient montes.</p>
                                <span class="badge">20+ Groups</span>
                            </div>
                        </div>

                        <div class="col-md-4" data-aos-delay="400">
                            <div class="organization-card">
                                <div class="icon-box">
                                    <i class="bi bi-book"></i>
                                </div>
                                <h5>Academic Clubs</h5>
                                <p>Aenean lacinia bibendum nulla sed consectetur. Sed posuere consectetur est at
                                    lobortis.
                                    Donec id elit non mi.</p>
                                <span class="badge">25+ Clubs</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 mt-5 athletics-programs" data-aos-delay="50">
                    <h3 class="mb-4 text-center">Talabalar Yangiliklari</h3>

                    <div class="athletics-slider swiper init-swiper">
                        
                        <div class="swiper-wrapper">
                            @foreach ($studentsNews as $news)
                                <div class="col-md-6 col-lg-3">
                                    <div class="swiper-slide">
                                        <div class="athletics-card">

                                            <img src="{{ asset('storage/' . $news->image) }}"class="img-fluid">

                                            <div class="athletics-content">
                                                <h5>{{ $news->title }}</h5>
                                                <p>{{ $news->short_content }}</p>
                                                <hr>
                                                <a href="{{ route('news.show', $news->id) }}">Show more <i
                                                        class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

                <div class="pt-3 mt-5 campus-facilities">
                    <h3 class="mb-4 text-center">Campus Facilities</h3>

                    <div class="row g-4">
                        @foreach ($campuses as $campus)
                            <div class="col-md-6 col-lg-3">
                                <div class="facility-card">
                                    <img src="{{ asset('storage/' . $campus->image) }}" class="img-fluid" alt="Housing">
                                    <div class="facility-info">
                                        <h5>{{ $campus->name }}</h5>
                                        <p>{{ $campus->short_info }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="pt-3 mt-5 support-services">
                    <h3 class="mb-4 text-center">Student Support Services</h3>

                    <div class="container my-5">

                        <div class="row justify-content-start g-4">
                            @foreach ($dormitories as $dormitory)
                                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="100">
                                    <div class="overflow-hidden border-0 card rounded-4 h-100 shadow-hover">
                                        <!-- Image Section with Overlay -->
                                        <div class="overflow-hidden position-relative card-img-wrapper">
                                            <img src="{{ asset('storage/' . $dormitory->image) }}" class="card-img-top"
                                                alt="{{ $dormitory->name }}"
                                                style="height: 260px; object-fit: cover; transition: transform 0.5s ease;">

                                            <!-- Gradient Overlay -->
                                            <div class="top-0 position-absolute start-0 w-100 h-100"
                                                style="background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.3) 100%);">
                                            </div>

                                            <!-- Availability Badge -->
                                            <div class="top-0 m-3 position-absolute end-0">
                                                @if ($dormitory->available_slots > 0)
                                                    <span class="px-3 py-2 shadow-sm badge bg-success rounded-pill">
                                                        <i class="bi bi-check-circle-fill me-1"></i>
                                                        Bo'sh joy bor
                                                    </span>
                                                @else
                                                    <span class="px-3 py-2 shadow-sm badge bg-danger rounded-pill">
                                                        <i class="bi bi-x-circle-fill me-1"></i>
                                                        To'liq band
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Quick Info Badge -->
                                            <div class="bottom-0 m-3 position-absolute start-0">
                                                <span class="px-3 py-2 bg-white shadow-sm badge text-dark">
                                                    <i class="bi bi-building text-danger me-1"></i>
                                                    Yotoqxona
                                                </span>
                                            </div>
                                        </div>

                                        <div class="p-4 card-body">
                                            <!-- Title -->
                                            <h5 class="mb-3 card-title fw-bold text-dark" style="font-size: 1.25rem;">
                                                {{ $dormitory->name }}
                                            </h5>

                                            <!-- Address -->
                                            <p class="mb-3 text-muted d-flex align-items-start">
                                                <i class="mt-1 bi bi-geo-alt-fill text-danger me-2"></i>
                                                <span>{{ $dormitory->address }}</span>
                                            </p>

                                            <!-- Info Grid -->
                                            <div class="mt-2 row g-3">
                                                <!-- Capacity -->
                                                <div class="col-6">
                                                    <div class="p-3 text-center info-box bg-light rounded-3 h-100">
                                                        <i class="mb-2 bi bi-people-fill text-primary fs-4 d-block"></i>
                                                        <div class="mb-1 fw-bold text-dark">{{ $dormitory->capacity }}
                                                        </div>
                                                        <p>Umumiy sig'im</p>
                                                    </div>
                                                </div>

                                                <!-- Available Slots -->
                                                <div class="col-6">
                                                    <div class="p-3 text-center info-box bg-light rounded-3 h-100">
                                                        <i class="mb-2 bi bi-door-open-fill text-success fs-4 d-block"></i>
                                                        <div class="mb-1 fw-bold text-dark">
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
                                                <div class="mb-2 d-flex justify-content-between align-items-center">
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
                                        <div class="p-4 pt-0 bg-white border-0 card-footer">
                                            <div class="gap-2 d-grid">
                                                <button class="shadow-sm btn btn-danger btn-lg rounded-pill apply-btn"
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
                                                class="pt-3 mt-3 d-flex justify-content-around align-items-center border-top">

                                                <div class="text-center">
                                                    <i class="bi bi-wifi text-primary"></i>
                                                    <p class="mt-1 d-block text-muted">Wi-Fi</p>
                                                </div>
                                                <div class="text-center">
                                                    <i class="bi bi-shield-check text-success"></i>
                                                    <p class="mt-1 d-block text-muted">Xavfsiz</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                                <div class="modal fade" id="dormitoryModal{{ $dormitory->id }}" tabindex="-1"
                                    aria-labelledby="dormitoryModalLabel{{ $dormitory->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                        <div class="border-0 shadow-lg modal-content">

                                            <!-- Modal Header with Image Background -->
                                            <div class="p-0 border-0 modal-header position-relative"
                                                style="height: 200px; overflow: hidden;">
                                                <img src="{{ asset('storage/' . $dormitory->image) }}"
                                                    alt="{{ $dormitory->name }}" class="w-100 h-100"
                                                    style="object-fit: cover; filter: brightness(0.7);">

                                                <!-- Overlay -->
                                                <div class="top-0 position-absolute start-0 w-100 h-100"
                                                    style="background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);">
                                                </div>

                                                <!-- Title -->
                                                <div class="bottom-0 p-4 position-absolute start-0 w-100">
                                                    <h3 class="mb-2 text-white modal-title fw-bold"
                                                        id="dormitoryModalLabel{{ $dormitory->id }}">
                                                        <i class="bi bi-building text-warning me-2"></i>
                                                        {{ $dormitory->name }}
                                                    </h3>
                                                    <p class="mb-0 text-white-50">
                                                        <i class="bi bi-geo-alt-fill me-1"></i>
                                                        {{ $dormitory->address }}
                                                    </p>
                                                </div>

                                                <!-- Close Button -->
                                                <button type="button"
                                                    class="top-0 m-3 btn-close btn-close-white position-absolute end-0"
                                                    data-bs-dismiss="modal" aria-label="Yopish"></button>
                                            </div>

                                            <div class="p-4 modal-body">
                                                <!-- Stats Cards -->
                                                <div class="mb-4 row g-3">
                                                    <div class="col-md-4">
                                                        <div class="border-0 card bg-primary bg-opacity-10 h-100">
                                                            <div class="text-center card-body">
                                                                <i class="mb-2 bi bi-people-fill text-primary fs-2"></i>
                                                                <h4 class="mb-1 fw-bold text-primary">
                                                                    {{ $dormitory->capacity }}</h4>
                                                                <p class="mb-0 text-muted small">Umumiy sig'im</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="border-0 card bg-success bg-opacity-10 h-100">
                                                            <div class="text-center card-body">
                                                                <i
                                                                    class="mb-2 bi bi-check-circle-fill text-success fs-2"></i>
                                                                <h4 class="mb-1 fw-bold text-success">
                                                                    {{ $dormitory->available_slots }}</h4>
                                                                <p class="mb-0 text-muted small">Bo'sh o'rinlar</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="border-0 card bg-warning bg-opacity-10 h-100">
                                                            <div class="text-center card-body">
                                                                <i class="mb-2 bi bi-graph-up-arrow text-warning fs-2"></i>
                                                                <h4 class="mb-1 fw-bold text-warning">
                                                                    {{ number_format((($dormitory->capacity - $dormitory->available_slots) / $dormitory->capacity) * 100, 0) }}%
                                                                </h4>
                                                                <p class="mb-0 text-muted small">Band etilgan</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Dormitory Rules -->
                                                <div class="mb-4 border-0 card bg-light">
                                                    <div class="card-body">
                                                        <h6 class="mb-3 fw-bold text-dark">
                                                            <i class="bi bi-shield-check text-info me-2"></i>
                                                            Yotoqxona qoidalari
                                                        </h6>
                                                        <div class="text-muted" style="line-height: 1.8;">
                                                            {{ strip_tags($dormitory->rules) }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Application Form -->
                                                <div class="border-0 shadow-sm card">
                                                    <div class="p-4 card-body">
                                                        <h5 class="mb-4 fw-bold text-dark">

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
                                                                        class="border-2 form-control form-control-lg"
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
                                                                        class="border-2 form-control form-control-lg"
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
                                                                        class="border-2 form-control form-control-lg"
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
                                                                        class="border-2 form-control form-control-lg"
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
                                                                        class="border-2 form-control form-control-lg"
                                                                        id="passport_number{{ $dormitory->id }}"
                                                                        name="passport_number" placeholder="AB1234567"
                                                                        pattern="[A-Z]{2}[0-9]{7}" required>
                                                                    <div class="invalid-feedback">
                                                                        Iltimos, to'g'ri passport raqam kiriting (AB1234567)
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Terms Checkbox -->
                                                            <div class="mt-4 form-check">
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
                                                                    class="shadow-sm btn btn-danger btn-lg w-100 rounded-pill">
                                                                    Ariza topshirish
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal Footer -->
                                            <div class="border-0 modal-footer bg-light">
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

                <div class="pt-3 mt-5 student-gallery">
                    <h3 class="mb-4 text-center">Student Life Gallery</h3>

                    <div class="row g-3">
                        <div class="col-md-4" data-aos-delay="50">
                            <a href="{{ asset('Front-end/assets/img/education/students-1.webp') }}"
                                class="gallery-item glightbox">
                                <img src="{{ asset('Front-end/assets/img/education/students-1.webp') }}"
                                    class="img-fluid" loading="lazy" alt="Student Life">
                                <div class="gallery-overlay">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4" data-aos-delay="50">
                            <a href="{{ asset('Front-end/assets/img/education/students-2.webp') }}"
                                class="gallery-item glightbox">
                                <img src="{{ asset('Front-end/assets/img/education/students-2.webp') }}"
                                    class="img-fluid" loading="lazy" alt="Student Life">
                                <div class="gallery-overlay">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ asset('Front-end/assets/img/education/students-3.webp') }}"
                                class="gallery-item glightbox">
                                <img src="{{ asset('Front-end/assets/img/education/students-3.webp') }}"
                                    class="img-fluid" loading="lazy" alt="Student Life">
                                <div class="gallery-overlay">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4" data-aos-delay="400">
                            <a href="{{ asset('Front-end/assets/img/education/students-4.webp') }}"
                                class="gallery-item glightbox">
                                <img src="{{ asset('Front-end/assets/img/education/students-4.webp') }}"
                                    class="img-fluid" loading="lazy" alt="Student Life">
                                <div class="gallery-overlay">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4" data-aos-delay="500">
                            <a href="{{ asset('Front-end/assets/img/education/students-5.webp') }}"
                                class="gallery-item glightbox">
                                <img src="{{ asset('Front-end/assets/img/education/students-5.webp') }}"
                                    class="img-fluid" loading="lazy" alt="Student Life">
                                <div class="gallery-overlay">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4" data-aos-delay="600">
                            <a href="{{ asset('Front-end/assets/img/education/students-6.webp') }}"
                                class="gallery-item glightbox">
                                <img src="{{ asset('Front-end/assets/img/education/students-6.webp') }}"
                                    class="img-fluid" loading="lazy" alt="Student Life">
                                <div class="gallery-overlay">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>



            </div>

        </section><!-- /Students Life Section -->

    </main>

   
    {{-- <style>
        /* Custom Styles */
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
        }

        .form-control-lg {
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(220, 53, 69, 0.3);
        }

        .modal-content {
            border-radius: 1rem;
            overflow: hidden;
        }

        .form-check-input:checked {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .invalid-feedback {
            font-size: 0.875rem;
        }

        /* Smooth scroll for modal */
        .modal-dialog-scrollable .modal-body {
            overflow-y: auto;
            max-height: calc(100vh - 200px);
        }

        /* Icon animation */
        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .bi-send-fill {
            animation: pulse 2s infinite;
        }
    </style> --}}
@endsection
