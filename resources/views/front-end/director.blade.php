@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Direktor</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Direktor</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->
        <!-- Courses Section -->
        <section id="courses" class="courses section">

            <div class="container">

                <div class="row">

                    @foreach ($direktors as $direktor)
                        <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                            <div class="course-item">
                                <img src="{{ asset('storage/' . $direktor->image) }}" class="img-fluid" alt="...">
                                <div class="course-content">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <p class="category">{{ $direktor->degree }}</p>
                                        <p class="price">{{ $direktor->role }}</p>
                                    </div>

                                    <h3><a href="{{ route('ustoz.show',$direktor->id) }}">{{ $direktor->name }}{{ $direktor->surname }}</a></h3>
                                    <p class="description">{{ Str::limit(strip_tags($direktor->short_content), 80, '...') }}
                                    </p>
                                    <div class="trainer d-flex justify-content-between align-items-center mt-3">
                                        <div class="trainer-profile d-flex align-items-center">
                                            <img src="assets/img/person/person-m-7.webp" class="img-fluid" alt="">
                                            <a href="{{ route('ustoz.show',$direktor->id) }}" class="btn btn-outline-info ">Ko'proq o'qish</a>
                                        </div>
                                        <div class="trainer-rank d-flex align-items-center mt-3">
                                             {{ $direktor->teacher_position }}
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- End Course Item-->
                    @endforeach

                </div>

            </div>

        </section><!-- /Courses Section -->

    </main>
@endsection
