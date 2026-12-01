@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Prorektor</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Prorektor</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->
        <!-- Courses Section -->
        <section id="courses" class="courses section">

            <div class="container">

                <div class="row">

                    @foreach ($allTeachers as $all)
                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-3" data-aos="zoom-in" data-aos-delay="100">
                            <div class="course-item">
                                <img src="{{ asset('storage/' . $all->image) }}" class="img-fluid h-75 w-100 gap-32" alt="...">
                                <div class="course-content">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <p class="category">{{ $all->degree }}</p>
                                        <p class="price">{{ $all->role }}</p>
                                    </div>

                                    <h3><a href="{{ route('ustoz.show',$all->id) }}">{{ $all->name }}{{ $all->surname }}</a></h3>
                                    <p class="description">{{ Str::limit(strip_tags($all->short_content), 80, '...') }}
                                    </p>
                                    <div class="trainer d-flex justify-content-between align-items-center mt-3">
                                        <div class="trainer-profile d-flex align-items-center">
                                            <img src="assets/img/person/person-m-7.webp" class="img-fluid" alt="">
                                            <a href="{{ route('ustoz.show',$all->id) }}" class="btn btn-outline-info ">Ko'proq o'qish</a>
                                        </div>
                                        <div class="trainer-rank d-flex align-items-center mt-3">
                                             {{ $all->teacher_position }}
                                          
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
