@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Biz haqimizda</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Biz haqimizda</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="about-content" data-aos="fade-up" data-aos-delay="200">
                            <h3>Bizning tarix</h3>
                            <h2>Universitetini tashkil etilishi</h2>
                            <p>“Qo‘qon universiteti” Andijon filiali sizga ertangi yuksalish uchun ilm va kuch beradi. Biz
                                sizga o‘rganishingiz va o‘sishingiz mumkin bo‘lgan barcha imkoniyatlarni taqdim etamiz!
                                O‘zingiz maqsad qilgan kelajakni yaratish uchun zamonaviy {{ $majorsCount }} ta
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
                                        <h4>Mutahassisliklar</h4>
                                        <p>Qo‘qon universiteti Andijon filiali sizga ertangi yuksalish uchun ilm va kuch
                                            beradi. Biz sizga o‘rganishingiz va o‘sishingiz mumkin bo‘lgan barcha
                                            imkoniyatlarni taqdim etamiz! O‘zingiz maqsad qilgan kelajakni yaratish
                                            uchun zamonaviy 12 ta mutaxassislikdan aynan sizga kerakligini tanlashingiz
                                            mumkin.</p>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <h4>Universitetini diplomining tan olinishi</h4>
                                        <p>Vazirlar Mahkamasining Qarori va “Ta’lim to‘g‘risida”gi Qonunning 31-bandiga
                                            muvofiq, Qo‘qon Universiteti Andijon filialining diplomlari O‘zbekiston
                                            Respublikasida oliy ma’lumot to‘g‘risidagi hujjat sifatida tan olinadi.</p>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <h4>Universitetini faoliyati</h4>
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

                            <div id="campusCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                                <div class="carousel-inner">
                                    @foreach ($campusImage as $index => $image)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $image->image) }}" class="d-block w-100 rounded"
                                                alt="{{ $image->name ?? 'Campus image' }}">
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

                <div class="row mt-5">
                    <div class="col-lg-12">
                        <div class="core-values" data-aos="fade-up" data-aos-delay="500">
                            <h3 class="text-center mb-4">Asosiy Qadriyatlar</h3>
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

        <!-- Leadership Section -->
        <section id="leadership" class="leadership section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">



                <div class="leadership-section" data-aos="fade-up">
                    <div class="section-header text-center">
                        <span class="subtitle">Our Team</span>
                        <h2 class="title">Meet Our Distinguished Leadership</h2>
                        <p class="description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc aliquet
                            scelerisque pellentesque. Praesent vestibulum scelerisque scelerisque.</p>
                    </div>

                    <div class="row g-4">
                        @foreach ($teachers as $tech)
                            <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="team-card">
                                    <div class="card-inner">
                                        <div class="card-front">
                                            <div class="member-image">
                                                <img src="{{ asset('storage/' . $tech->image) }}" alt="Principal"
                                                    class="img-fluid">
                                            </div>
                                            <div class="member-info">
                                                <h4>{{ $tech->surname }}{{ $tech->name }} </h4>
                                                <p>{{ $tech->teacher_position }}</p>
                                            </div>
                                        </div>
                                        <div class="card-back">
                                            <h4>{{ $tech->surname }}{{ $tech->name }} </h4>
                                            <p class="position">{{ $tech->specialist }}</p>
                                            <p class="bio">{{ strip_tags($tech->short_content) }}</p>
                                            <div class="social-links">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

            </div>

        </section><!-- /Leadership Section -->

    </main>
@endsection
