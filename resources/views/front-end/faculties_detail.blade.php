@extends('front-end.master')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">

                <h1 class="mb-2 mb-lg-0">{{ $faculty->title }}</h1>

                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">{{ $faculty->title }}</li>
                    </ol>
                </nav>

            </div>
        </div>



        <section class="blog-details section">

            <div class="container" data-aos="fade-up">

                <article class="article">

                    <div class="article-header">

                        <h1 class="title">{{ $faculty->title }}</h1>

                        <div class="article-meta">

                            <span>
                                <i class="bi bi-calendar4-week"></i>
                                {{ \Carbon\Carbon::parse($faculty->created_at)->format('F d, Y') }}
                            </span>

                        </div>

                    </div>


                    <!-- Image -->
                    <div class="article-featured-image">
                        <img src="{{ asset('storage/' . $faculty->image) }}" class="rounded">
                    </div>



                    <div class="mt-4 row">

                        <!-- LEFT CONTENT -->
                        <div class="col-lg-8">

                            <h3 class="text-center text-black">
                                {!! $faculty->short_content !!}
                            </h3>

                            <hr>

                            <h3>Fakultet haqida</h3>

                            <p>
                                {{ $faculty->content ?? 'Bu fakultet zamonaviy bilimlarni berishga ixtisoslashgan. Talabalar nazariy va amaliy bilimlarni chuqur o‘rganish imkoniyatiga ega.' }}
                            </p>



                            <h3 class="mt-4">Ta'lim imkoniyatlari</h3>

                            <ul>

                                <li>Bakalavr va magistratura dasturlari</li>
                                <li>Zamonaviy laboratoriyalar</li>
                                <li>Xalqaro almashinuv dasturlari</li>
                                <li>Amaliy tajriba va internship</li>

                            </ul>



                            <h3 class="mt-4">Talabalar uchun imkoniyatlar</h3>

                            <p>

                                Talabalar zamonaviy texnologiyalar bilan ishlash, ilmiy tadqiqotlar olib borish
                                va xalqaro loyihalarda qatnashish imkoniyatiga ega.

                            </p>

                        </div>



                        <!-- RIGHT SIDEBAR -->
                        <div class="col-lg-4">

                            <div class="mb-4 shadow-sm card">

                                <div class="card-header">
                                    <h5>Fakultet ma'lumotlari</h5>
                                </div>

                                <div class="card-body">

                                    <ul class="list-unstyled">

                                        <li class="mb-2">
                                            <label>Daraja:</label>
                                            {{ $faculty->degree }}
                                        </li>

                                        <li class="mb-2">
                                            <label>O'quv yili:</label>
                                            {{ $faculty->duration }}
                                        </li>

                                        <li class="mb-2">
                                            <label>Talabalar soni:</label>
                                            {{ $faculty->students }}
                                        </li>

                                        <li class="mb-2">
                                            <label>Yillik kontrakt:</label>
                                            {{ number_format($faculty->price) }} so'm
                                        </li>

                                    </ul>
                                   
                                        <a href="{{ $faculty->qabul_link }}"  target="_blank" style="color: blue;">

                                            Qabul {{ \Carbon\Carbon::now()->year }}

                                        </a>
                                    
                                </div>

                            </div>



                            <div class="shadow-sm card">

                                <div class="card-header">
                                    <h5>Kontakt</h5>
                                </div>

                                <div class="card-body">

                                    <p>
                                        <i class="bi bi-geo-alt"></i>
                                        Universitet kampusi
                                    </p>

                                    <p>
                                        <i class="bi bi-telephone"></i>
                                        +998 90 000 00 00
                                    </p>

                                    <p>
                                        <i class="bi bi-envelope"></i>
                                        info@university.uz
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </article>

            </div>

        </section>

    </main>
@endsection
