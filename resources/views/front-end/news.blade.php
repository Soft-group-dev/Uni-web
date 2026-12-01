@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">News</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">News</li>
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
                        <!-- Featured Article -->
                        @foreach ($latest as $latest)
                            <article class="featured-post position-relative mb-4" data-aos="fade-up">
                                <img src="{{ asset('storage/' . $latest->image) }}" alt="Featured post" class="img-fluid">
                                <div class="post-overlay">
                                    <div class="post-content">
                                        <div class="post-meta">
                                            <span class="category">{{ $latest->category }}</span>
                                            <span
                                                class="date text-white">{{ \Carbon\Carbon::parse($latest->created_at)->format('m/d/Y') }}</span>
                                        </div>
                                        <h2 class="post-title">
                                            <a href="#">{{ $latest->title }}</a>
                                        </h2>
                                        <p class="post-excerpt">{{ $latest->short_content }}</p>
                                       
                                    </div>
                                </div>
                            </article>
                        @endforeach
                        <!-- Secondary Articles -->
                        <div class="row g-4">
                            @foreach ($news as $new)
                                <div class="col-md-6">
                                    <article class="secondary-post" data-aos="fade-up">
                                        <div class="post-image">
                                            <img src="{{ asset('storage/' . $new->image) }}" alt="Post"
                                                class="img-fluid">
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
                                {{ $news->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div><!-- End Main Content Area -->

                    <!-- Sidebar with Tabs -->
                    <div class="col-lg-4">
                        <div class="news-tabs" data-aos="fade-up" data-aos-delay="200">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#top-stories"
                                        type="button">Yangiliklar</button>
                                </li>

                            </ul>

                            <div class="tab-content">
                                <!-- Top Stories Tab -->
                                <div class="tab-pane fade show active" id="top-stories">
                                    @foreach ($news_skip1 as $new)
                                        <article class="tab-post">
                                            <div class="row g-0 align-items-center">
                                                <div class="col-4">
                                                    <img src="{{ asset('storage/' . $new->image) }}" alt="Post"
                                                        class="img-fluid">
                                                </div>
                                                <div class="col-8">
                                                    <div class="post-content">
                                                        <span class="category">{{ $new->category }}</span>
                                                        <h4 class="post-title"><a href="#">{{ $new->title }}</a>
                                                        </h4>
                                                      
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach

                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /News Hero Section -->





    </main>
@endsection
