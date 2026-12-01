@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1>Pricing</h1>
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
                        <li class="current">Yo'nalishlar</li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <!-- Pricing Section -->
        <section id="pricing" class="pricing section">

            <div class="container">

                <div class="row gy-3">
                    @foreach ($majors as $major)
                        <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="pricing-item">
                                <img src="{{ asset('storage/' . $major->image) }}" alt="Free Plan"
                                    class="card-img-top rounded-circle mx-auto mt-3"
                                    style="width:120px;height:120px;object-fit:cover;">
                                <h4><sup>So'm</sup>{{ $major->price }}<span> / Yillik</span></h4>
                                <ul>
                                    <li>{{ $major->title }} </li>
                                    <li>O'quvchilar soni <span class="badge bg-success">{{ $major->students }}</span></li>
                                    <li>Daraja <span class="badge bg-success">{{ $major->degree }}</span></li>
                                    <p>{{ $major->short_content }}</p>
                                </ul>
                                <div class="btn-wrap">
                                    <a href="{{ $major->qabul_link }}" class="btn-buy">Qabul {{ \Carbon\Carbon::now()->year }}</a>
                                </div>
                            </div>
                        </div><!-- End Pricing Item -->
                    @endforeach


                </div>

            </div>

        </section><!-- /Pricing Section -->

    </main>
@endsection
