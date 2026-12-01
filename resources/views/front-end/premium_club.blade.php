@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Talabalar premium klubi</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{route('home')}}">Home</a></li>
                        <li class="current">Talabalar premium klubi</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- News Hero Section -->
        <section id="news-hero" class="news-hero section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row g-4">
                    <!-- Main Content Area -->
                    <div class="col-lg-8">
                       
                        <div class="row g-4">
                            @foreach ($premium as $new)
                                <div class="col-md-6">
                                    <article class="secondary-post" data-aos="fade-up">
                                        <div class="post-image">
                                            <img src="{{ asset('storage/' . $new->image) }}" alt="Post"
                                                class="img-fluid w-100 h-75"  >
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span class="category">{{ $new->category }}</span>
                                                <span
                                                    class="date">{{ \Carbon\Carbon::parse($new->created_at)->format('m/d/Y') }}
                                                </span>
                                            </div>
                                            <h3 class="post-title ">
                                                <a href="{{route('news.show',$new->id)}}" >{{ $new->title }}</a>
                                            </h3>
                                            <p>
                                                {{ $new->short_content }}
                                            </p>
                                        </div>
                                    </article>
                                </div>
                            @endforeach

                            {{-- Paginatsiya tugmalari --}}
                            <div class="d-flex justify-content-center mt-4">
                                {{ $premium->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div><!-- End Main Content Area -->
                </div>
            </div>
        </section><!-- /News Hero Section -->





    </main>
@endsection
