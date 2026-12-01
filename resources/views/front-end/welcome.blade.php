@extends('front-end.master')
@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title></title>
    </head>

    <body>


        <main class="main">

            <!-- Hero Section -->
            <section id="hero" class="hero section">

                <div class="hero-wrapper">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-delay="100">
                                <h1>{{ __('message.Qo\'qon universiteti Andijon filillali') }}</h1>
                                <p>{{ __('message.Kokand University') }} </p>
                                <div class="stats-row">
                                    {{-- <div class="stat-item">
                                         <span class="stat-number">96%</span>
                                        <span class="stat-label">Employment Rate</span> 
                                    </div> --}}
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $ratio }}:1</span>
                                        <span class="stat-label">{{ __('message.Student-Teacher Ratio') }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $programs }}+</span>
                                        <span class="stat-label">{{ __('message.Programs') }}</span>
                                    </div>
                                </div>
                                <div class="action-buttons">
                                    <a href="#" class="btn-primary">{{ __('message.Start Your Journey') }}</a>
                                    <a href="#" class="btn-secondary">{{ __('message.Virtual Tour') }}</a>
                                </div>
                            </div>
                            <div class="col-lg-6 hero-media" data-aos="zoom-in" data-aos-delay="200">
                                <video src="{{ asset('Back-end/assets/univer.MOV') }}" class="img-fluid main-image" autoplay
                                    muted loop></video>

                                <div class="image-overlay">
                                    <div class="badge-accredited">
                                        <i class="bi bi-patch-check-fill"></i>
                                        <span>{{ __('message.Cheksiz Imkoniyatlar') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="feature-cards-wrapper" data-aos="fade-up" data-aos-delay="300">
                    <div class="container">
                        <div class="row gy-4">
                            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="bi bi-book-fill"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3>{{ __('message.Yangicha ta’lim dasturi') }}</h3>
                                        <p> {{ __('message.ta’lim dasturi KUAF') }} </p>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                                <div class="feature-card active">
                                    <div class="feature-icon">
                                        <i class="bi bi-laptop-fill"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3>{{ __('message.Zamonaviy Imkoniyatlar') }}</h3>
                                        <p>{{ __('message.Zamonaviy Imkoniyatlar talabalar') }} </p>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3>{{ __('message.Malakali O‘qituvchilar') }}</h3>
                                        <p>{{ __('message.Malakali o‘qituvchilar KUAF') }}</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section><!-- /Hero Section -->

            <!-- About Section -->
            <section id="about" class="about section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="about-content" data-aos="fade-up" data-aos-delay="200">
                                <h3>{{ __('message.Our History') }}</h3>
                                <h2>{{ __('message.University Establishment') }}</h2>
                                <p>{{ __('message.About Intro', ['count' => $majorsCount]) }}</p>
                                mutaxassislikdan aynan sizga kerakligini tanlashingiz mumkin.</p>

                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <div class="timeline-content">
                                            <h4>2019</h4>

                                            <p>Qo‘qon universiteti Andijon filiali (ing. Kokand University Andijan branch) –
                                                O‘zbekiston Respublikasi Vazirlar Mahkamasining 2019-yil 17-avgustdagi
                                                683-sonli “Qo‘qon universitetini tashkil etish to‘g‘risida”gi qaroriga
                                                binoan nodavlat oliy ta’lim muassasasi sifatida faoliyat yuritadi.p>

                                        </div>
                                    </div>

                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <div class="timeline-content">
                                            <h4>{{ __('message.Specialties') }}</h4>
                                            <p>{{ __('message.Mutahassisliklar matn') }}</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <div class="timeline-content">
                                            <h4>{{ __('message.Diploma Recognition') }}</h4>
                                            <p>{{ __('message.Diploma Recognition text') }}</p>
                                        </div>
                                    </div>

                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <div class="timeline-content">
                                            <h4>{{ __('message.University Operations') }}</h4>
                                            <p>Universitetga xalqaro e’tirof etilgan reytinglarning (Times Higher Education
                                                – THE, Quacquarelli Symonds – QS) top-1000 talik ro‘yxatiga kirgan oliy
                                                ta’lim muassasalari bilan hamkorlik o‘rnatish, shuningdek, kunduzgi,
                                                sirtqi-masofaviy va maxsus sirtqi ta’lim shakllarida bakalavr yo‘nalishlari
                                                mutaxassisliklari dasturlari asosida o‘qitish huquqi berilgan. Universitet
                                                o‘z faoliyatini Ta’lim sifatini nazorat qilish davlat inspeksiyasi tomonidan
                                                berilgan litsenziya asosida olib boradi.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="about-image" data-aos="zoom-in">


                                <div id="campusCarousel" class="carousel slide" data-bs-ride="carousel"
                                    data-bs-interval="3000">
                                    <div class="carousel-inner">
                                        @foreach ($campusImage as $index => $image)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/' . $image->image) }}"
                                                    class="rounded d-block w-100"
                                                    alt="{{ $image->name ?? 'Campus image' }}"
                                                    style="height: 400px; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>





                                <div class="mission-vision" data-aos="fade-up" data-aos-delay="400">
                                    <div class="mission">
                                        <h3>Bizning Maqsadimiz</h3>
                                        <p>Bizning missiyamiz — talabalarga sifatli ta’lim berish, ularning bilim va
                                            ko‘nikmalarini rivojlantirish hamda jamiyatga foyda keltiradigan yetuk
                                            mutaxassislarni tayyorlashdir.</p>

                                    </div>

                                    <div class="vision">
                                        <h3>Bizning Kelajagimiz</h3>
                                        <p>Bizning Kelajagimiz — zamonaviy bilim va innovatsiyalar asosida raqobatbardosh,
                                            yetakchi mutaxassislarni tayyorlash, ularning global miqyosda muvaffaqiyat
                                            qozonishiga
                                            yo‘l ochishdir.</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 row">
                        <div class="col-lg-12">
                            <div class="core-values" data-aos="fade-up" data-aos-delay="500">
                                <h3 class="mb-4 text-center">Asosiy Qadriyatlar</h3>
                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                                    <div class="col">
                                        <div class="value-card">
                                            <div class="value-icon">
                                                <i class="bi bi-book"></i>
                                            </div>
                                            <h4>Akademik Yutuqlar</h4>
                                            <p>Akademik yutuqlar KUAF talabalarining bilim darajasi va ilmiy salohiyatini
                                                yuksaltirishga qaratilgan bo‘lib, ta’lim sifati doimiy ravishda oshirib
                                                boriladi.</p>

                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="value-card">
                                            <div class="value-icon">
                                                <i class="bi bi-people"></i>
                                            </div>
                                            <h4>Jamoatchilik Ishtiroki</h4>
                                            <p>Jamoatchilik ishtiroki KUAFda talabalarni ijtimoiy hayotga faol jalb qilish,
                                                hamkorlik va mas’uliyatni rivojlantirishga xizmat qiladi.</p>

                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="value-card">
                                            <div class="value-icon">
                                                <i class="bi bi-lightbulb"></i>
                                            </div>
                                            <h4>Innovatsiya</h4>
                                            <p>Innovatsiya — bu yangi g‘oyalar, yondashuvlar va texnologiyalar orqali
                                                rivojlanish
                                                hamda yangilik yaratish jarayonidir.</p>

                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="value-card">
                                            <div class="value-icon">
                                                <i class="bi bi-globe"></i>
                                            </div>
                                            <h4>Global Nigoh</h4>
                                            <p>Global nigoh talabalarni dunyoqarashini kengaytiradi, turli madaniyat va
                                                xalqaro tajribalarni o‘rganishga imkon yaratadi.</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </section><!-- /About Section -->

            <!-- Featured Programs Section -->
            <section id="featured-programs" class="featured-programs section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Bizning Yo‘nalishlar</h2>
                    <p>Qo‘qon Universiteti Andijon filiali tanlangan dasturlari talabalarga sifatli ta’lim va amaliy
                        ko‘nikmalarni taqdim etadi. Har bir dastur innovatsion yondashuv va cheksiz imkoniyatlarni taklif
                        qiladi.</p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row gy-5">
                        @foreach ($major as $major)
                            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                                <div class="program-banner">
                                    <div class="banner-image">
                                        <img src="{{ asset('storage/' . $major->image) }}" alt="{{ $major->title }}">
                                        <div class="banner-badge">
                                            <span class="badge-text">{{ $major->title }}</span>
                                        </div>
                                    </div>
                                    <div class="banner-info">
                                        <div class="program-header">
                                            <h3>{{ $major->title }}</h3>
                                            <div class="program-stats">
                                                <span><i class="bi bi-people-fill"></i> {{ $major->students }}+
                                                    Students</span>
                                                <span><i class="bibi bi-wallet-fill"></i>
                                                    {{ number_format($major->price, 2, '.', ',') }} </span>
                                            </div>
                                        </div>
                                        <p>{{ strip_tags(html_entity_decode($major->short_content)) }}</p>
                                        <div class="program-details">
                                            <div class="detail-item">
                                                <i class="bi bi-calendar-check"></i>
                                                <span>Duration: {{ $major->duration }} Years</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="bi bi-mortarboard-fill"></i>
                                                <span>{{ $major->degree }} Degree</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('faculties.show', $major->id) }}" class="discover-btn">Discover
                                            Program</a>
                                    </div>
                                </div>
                            </div><!-- End Program Banner -->
                        @endforeach
                        <div class="col-lg-6">
                            <div class="programs-grid">
                                <div class="row g-3">
                                    @foreach ($majors as $major)
                                        <div class="col-12" data-aos="fade-left" data-aos-delay="200">
                                            <div class="program-item">
                                                <div class="item-icon">
                                                    <img src="{{ asset('storage/' . $major->image) }}" alt="Program">
                                                </div>
                                                <a href="{{ route('faculties.show', $major->id) }}">
                                                    <div class="item-content">
                                                        <h4>{{ $major->title }}</h4>
                                                        <p>{{ strip_tags(html_entity_decode($major->short_content)) }}</p>
                                                        <div class="meta-info">
                                                            <span>{{ $major->duration }} Years</span>
                                                            <span>{{ $major->degree }} Degree</span>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div class="item-arrow">
                                                    <i class="bi bi-arrow-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div><!-- End Programs Grid -->
                    </div>
                </div>
                </div>

            </section><!-- /Featured Programs Section -->

            <!-- Students Life Block Section -->
            <section id="students-life-block" class="students-life-block section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Students Life</h2>
                    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    @foreach ($studentNews as $news)
                        <div class="mb-5 row align-items-center g-5">

                            <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
                                <div class="hero-image-wrapper">
                                    <img src="{{ asset('storage/' . $news->image) }}" alt="Student Life">

                                    <div class="floating-card" data-aos="zoom-in" data-aos-delay="400">
                                        <div class="card-icon">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                        <div class="card-content">
                                            <span class="card-number">{{ $students }}+</span>
                                            <span class="card-label">Active Students</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
                                <div class="content-wrapper">
                                    <div class="section-badge" data-aos="fade-up" data-aos-delay="350">
                                        <span>Student Life</span>
                                    </div>
                                    <h2 data-aos="fade-up" data-aos-delay="400">{{ $news->title }}</h2>
                                    <p class="lead-text" data-aos="fade-up" data-aos-delay="450">
                                        {{ strip_tags(html_entity_decode($news->content)) }}
                                    </p>

                                    <div class="info-grid" data-aos="fade-up" data-aos-delay="500">
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="bi bi-calendar-event"></i>
                                            </div>
                                            <div class="info-text">
                                                <strong>Year-Round Events</strong>
                                                <span>Duis aute irure dolor in reprehenderit voluptate</span>
                                            </div>
                                        </div>

                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="bi bi-award"></i>
                                            </div>
                                            <div class="info-text">
                                                <strong>Achievement Programs</strong>
                                                <span>Excepteur sint occaecat cupidatat non proident</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="cta-section" data-aos="fade-up" data-aos-delay="600">
                                        <a href="{{ route('students.life') }}" class="btn-primary">Discover More</a>

                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>

            </section><!-- /Students Life Block Section -->


            <!-- Stats Section -->
            <section id="stats" class="stats section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row justify-content-center">
                        <div class="text-center col-lg-8">
                            <div class="intro-content" data-aos="fade-up" data-aos-delay="200">
                                <h2 class="section-heading">Transforming Lives Through Quality Education</h2>
                                <p class="section-description">Sed do eiusmod tempor incididunt ut labore et dolore magna
                                    aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                                    aliquip ex ea commodo consequat.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 row g-4">
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="metric-card" data-aos="flip-left" data-aos-delay="300">
                                <div class="metric-header">
                                    <div class="metric-icon-wrapper">
                                        <i class="bi bi-mortarboard-fill"></i>
                                    </div>
                                    <div class="metric-value">
                                        <span data-purecounter-start="0" data-purecounter-end="87"
                                            data-purecounter-duration="1" class="purecounter"></span>%
                                    </div>
                                </div>
                                <div class="metric-info">
                                    <h4>Success Rate</h4>
                                    <p>Alumni employment within 6 months</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="metric-card" data-aos="flip-left" data-aos-delay="400">
                                <div class="metric-header">
                                    <div class="metric-icon-wrapper">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div class="metric-value">
                                        <span data-purecounter-start="0" data-purecounter-end="8"
                                            data-purecounter-duration="1" class="purecounter"></span>
                                    </div>
                                </div>
                                <div class="metric-info">
                                    <h4>Campus Locations</h4>
                                    <p>Across the country serving students</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="metric-card" data-aos="flip-left" data-aos-delay="500">
                                <div class="metric-header">
                                    <div class="metric-icon-wrapper">
                                        <i class="bi bi-trophy-fill"></i>
                                    </div>
                                    <div class="metric-value">
                                        <span data-purecounter-start="0" data-purecounter-end="250"
                                            data-purecounter-duration="1" class="purecounter"></span>+
                                    </div>
                                </div>
                                <div class="metric-info">
                                    <h4>Awards Received</h4>
                                    <p>Recognition for educational excellence</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="metric-card" data-aos="flip-left" data-aos-delay="600">
                                <div class="metric-header">
                                    <div class="metric-icon-wrapper">
                                        <i class="bi bi-globe"></i>
                                    </div>
                                    <div class="metric-value">
                                        <span data-purecounter-start="0" data-purecounter-end="65"
                                            data-purecounter-duration="1" class="purecounter"></span>+
                                    </div>
                                </div>
                                <div class="metric-info">
                                    <h4>Countries Represented</h4>
                                    <p>Diverse international student body</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 row">
                        <div class="col-lg-12">
                            <div class="highlights-section" data-aos="fade-up" data-aos-delay="700">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="highlights-content">
                                            <h3 class="highlights-title">Building Tomorrow's Leaders Today</h3>
                                            <p class="highlights-text">Duis aute irure dolor in reprehenderit in voluptate
                                                velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat
                                                cupidatat non proident, sunt in culpa qui officia deserunt mollit anim.</p>
                                            <div class="highlights-features">
                                                <div class="feature-item" data-aos="fade-right" data-aos-delay="800">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    <span>Innovative curriculum design</span>
                                                </div>
                                                <div class="feature-item" data-aos="fade-right" data-aos-delay="900">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    <span>World-class faculty expertise</span>
                                                </div>
                                                <div class="feature-item" data-aos="fade-right" data-aos-delay="1000">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    <span>Comprehensive student support</span>
                                                </div>
                                            </div>
                                            <div class="highlights-cta">
                                                <a href="#" class="cta-btn primary">Explore Programs</a>
                                                <a href="#" class="cta-btn secondary">Download Brochure</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="highlights-gallery">
                                            <div class="gallery-grid">
                                                @foreach ($galleries as $index => $item)
                                                    <div class="gallery-item {{ $index == 0 ? 'large' : 'small' }}"
                                                        data-aos="zoom-in" data-aos-delay="{{ 800 + $index * 100 }}">

                                                        <img src="{{ asset('storage/' . $item->image) }}"
                                                            alt="Gallery Image" loading="lazy">

                                                        <div class="gallery-overlay">
                                                            <h5>{{ $item->title ?? 'Image' }}</h5>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </section><!-- /Stats Section -->

            <!-- Recent News Section -->
            <section id="recent-news" class="recent-news section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Recent News</h2>
                    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row gy-4">
                        @foreach ($Allnews as $new)
                            <div class="col-xl-6" data-aos="fade-up" data-aos-delay="100">
                                <article class="post-item d-flex">
                                    <div class="post-img">
                                        <img src="{{ asset('storage/' . $new->image) }}" alt="" loading="lazy">
                                    </div>

                                    <div class="post-content flex-grow-1">
                                        <a href="#" class="category">{{ $new->category }}</a>

                                        <h2 class="post-title">
                                            <a href="{{ route('news.show', $new->id) }}">{{ $new->title }}</a>
                                        </h2>

                                        <p class="post-description">
                                            {{ $new->short_content }}
                                        </p>

                                        <div class="post-meta">

                                            <span
                                                class="post-date">{{ \Carbon\Carbon::parse($new->created_at)->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </article>
                            </div><!-- End post item -->
                        @endforeach


                    </div>

                </div>

            </section><!-- /Recent News Section -->

            <!-- Events Section -->
            <section id="events" class="events section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Events</h2>
                    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row g-4">
                        @foreach ($events as $event)
                            @php
                                $date = \Carbon\Carbon::parse($event->created_at);
                                $month = strtoupper($date->format('M'));
                                $day = $date->format('d');
                                $time = \Carbon\Carbon::parse($event->created_at)->format('g:i A');
                            @endphp
                            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                                <div class="event-item">
                                    <div class="event-image">
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="Workshop">
                                        <div class="event-date-overlay">
                                            <span class="date">{{ $month }}<br>{{ $day }}</span>
                                        </div>
                                    </div>
                                    <div class="event-details">
                                        <div class="event-category">
                                            <span class="badge academic">{{ $event->category }}</span>
                                            <span class="event-time">{{ $time }}</span>
                                        </div>
                                        <h3>{{ $event->title }}</h3>
                                        <p> {{ strip_tags(html_entity_decode($event->about)) }}
                                        </p>
                                        <div class="event-info">
                                            <div class="info-row">
                                                <i class="bi bi-geo-alt"></i>
                                                <span>{{ $event->address }}</span>
                                            </div>

                                        </div>
                                        <div class="event-footer">
                                            <a href="{{ route('events.show', $event->id) }}"
                                                class="register-btn">Register
                                                Now</a>
                                            <div class="event-share">
                                                <i class="bi bi-share"></i>
                                                <i class="bi bi-heart"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>



                </div>

            </section><!-- /Events Section -->

        </main>
    </body>

    </html>
@endsection
