@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Fakultetlar</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Fakultetlar</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <div class="container my-4">
            <div class="row">
                @foreach ($faculties as $faculty)
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm border-0 p-3">
                            <h5 class="card-title">{{ $faculty->name }}</h5>

                            @if ($faculty->code)
                                <p class="mb-1"><h1 >Kod:</h1  > {{ $faculty->code }}</p>
                            @endif
                            @if ($faculty->dean_name)
                                <p class="mb-1"><h2>Dekan:</h2> {{ $faculty->dean_name }}</p>
                            @endif
                            @if ($faculty->phone)
                                <p class="mb-1"><h2>Telefon:</h2> {{ $faculty->phone }}</p>
                            @endif
                            @if ($faculty->email)
                                <p class="mb-1"><h2>Email:</h2> {{ $faculty->email }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>


    </main>
@endsection
