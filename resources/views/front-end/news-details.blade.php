@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">{{ $news->title }}</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{route('news')}}">News</a></li>
                        <li class="current">News Details</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Blog Details Section -->
        <section id="blog-details" class="blog-details section">
            <div class="container" data-aos="fade-up">

                <article class="article">
                    <div class="article-header">
                        <div class="meta-categories" data-aos="fade-up">
                            <a href="#" class="category">{{ $news->category }}</a>
                        </div>

                        <h1 class="title" data-aos="fade-up" data-aos-delay="100">{{ $news->short_content }}</h1>

                        <div class="article-meta" data-aos="fade-up" data-aos-delay="200">
                            <div class="author">


                            </div>
                            <div class="post-info">
                                <span style="font-size: 25px"><i
                                        class="bi bi-calendar4-week"></i>{{ \Carbon\Carbon::parse($news->created_at)->format('M.d.Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="article-featured-image" data-aos="zoom-in">
                        <img src="{{ asset('storage/' . $news->image) }}" alt="UI Design Evolution" class="img-fluid">
                    </div>
                    <strong class="text-center">{{ strip_tags($news->content) }}</strong>
                </article>
            </div>
        </section>



    </main>
@endsection
