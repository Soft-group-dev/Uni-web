<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Kokand University Andijan Branch') }}</title>
    <meta name="description" content="{{ __('Official website of Kokand University Andijan Branch') }}">
    <meta name="keywords" content="{{ __('KUAF, Qo\'qon universiteti, Andijon filiali, universitet, ta\'lim') }}">

    <link rel="icon" type="image/png" href="{{ asset('Front-end/assets/img/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Poppins:wght@300;400;600;700&family=Raleway:wght@400;600;700&display=swap"
        rel="stylesheet">

    <link href="{{ asset('Front-end/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Front-end/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('Front-end/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('Front-end/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Front-end/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Front-end/assets/css/main.css') }}" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

</head>

<body class="index-page">

    <header class="header sticky-top bg-white shadow-sm">

        <div class="container-fluid px-3 px-xl-5">


            <!-- Navbar -->
            <nav class="navmenu">
                <!-- Header tepada -->
                <div class="border-bottom pb-2 mb-2 ">

                    <div class="container d-flex justify-content-center align-items-center flex-wrap gap-3 text-center">

                        <!-- LANGUAGE -->
                        <div class="dropdown">
                            <a class="dropdown-toggle text-decoration-none text-dark d-flex align-items-center justify-content-center"
                                href="#" data-bs-toggle="dropdown">
                                @if (app()->getLocale() == 'uz')
                                    <img src="{{ asset('Front-end/assets/img/uz.png') }}" width="22"
                                        class="me-1">
                                    O'zb
                                @else
                                    <img src="{{ asset('Front-end/assets/img/gb.png') }}" width="22"
                                        class="me-1">
                                    Eng
                                @endif
                            </a>

                            <ul class="dropdown-menu text-center">
                                <li><a class="dropdown-item" href="{{ route('lang.switch', 'uz') }}">O'zb</a></li>
                                <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">Eng</a></li>
                            </ul>
                        </div>

                        <!-- EMAIL -->
                        <a href="mailto:info@kuaf.uz"
                            class="text-dark text-decoration-none d-flex align-items-center gap-1 small">
                            <i class="bi bi-envelope fs-6"></i>
                            <span class="d-none d-md-inline">info@kuaf.uz</span>
                        </a>

                        <!-- PHONE -->
                        <a href="tel:++998742002222"
                            class="text-dark text-decoration-none d-flex align-items-center gap-1 small">
                            <i class="bi bi-telephone fs-6"></i>
                            <span class="d-none d-md-inline">+998 74 200 22 22</span>
                        </a>

                        <!-- QUICK LINKS -->
                        <a href="https://my.kuaf.uz/" target="_blank" class="text-dark text-decoration-none small"><small>My
                            KUAF</small></a>
                        <a href="https://lib.kuaf.uz/" target="_blank"
                            class="text-dark text-decoration-none small"><small>Mutolaa</small></a>
                        <a href="https://student.kuaf.uz/dashboard/login" target="_blank"
                            class="text-dark text-decoration-none small"><small>Hemis</small></a>
                        <a href="{{ asset('files/license.pdf') }}" download
                            class="text-dark text-decoration-none small"><small>Litsenziya</small></a>

                        <!-- USER ICONS -->
                        @auth
                            @php
                                $user = Auth::user();
                                $unread = $user->unreadNotifications()->count();
                            @endphp

                            <div class="d-flex align-items-center gap-3 justify-content-center mt-2 mt-md-0">

                                <a href="{{ route('notifications.index') }}" class="position-relative text-dark">
                                  <small><i class="bi bi-bell fs-4"></i></small>  
                                    @if ($unread > 0)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $unread }}
                                        </span>
                                    @endif
                                </a>

                                <a href="{{ route('profile.show') }}" class="text-dark">
                                    <small><i class="bi bi-person fs-4"></i></small>
                                </a>

                                <a href="{{ route('logout') }}" class="text-dark"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <small><i class="bi bi-box-arrow-right fs-4"></i></small>
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>

                            </div>
                        @endauth

                    </div>

                </div>
                <ul class="container d-flex justify-content-center align-items-center flex-wrap gap-1 text-center">
                    <li><a href="{{ route('home') }}">{{ __('message.Bosh sahifa') }}</a></li>

                    <!-- Universitet haqida -->
                    <li class="dropdown">
                        <a href="{{ route('about') }}">
                            <span>Universitet haqida</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                        </a>
                        <ul>
                            <li><a href="{{ route('about') }}">Universitet haqida</a></li>
                            <li><a href="{{ route('news') }}">{{ __('message.Yangiliklar') }}</a></li>
                            <li><a href="{{ route('events') }}">{{ __('message.Tadbirlar') }}</a></li>
                            {{-- <li><a href="{{ route('grant') }}">{{ __('message.Grantarga ariza topshirish') }}</a></li> --}}
                            <li><a href="{{ route('courses') }}">{{ __('message.To\'garaklar') }}</a></li>
                            {{-- <li><a href="{{ route('apps.my') }}">{{ __('message.Arizalar') }}</a></li> --}}
                            <li><a href="{{ route('pricing') }}">{{ __('message.Yonalishlar') }}</a></li>
                        </ul>
                    </li>

                    <!-- O'quv ishlari -->
                    <li class="dropdown">
                        <a href="#"><span>O'quv ishlari</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            {{-- <li><a href="{{ route('notifications') }}">Bildirishnomalar</a></li> --}}
                            <li><a href="{{ route('academic_calendar') }}">Akademik taqvim</a></li>
                            <li><a href="{{ route('payment_structure') }}">To‘lovlar tuzilmasi</a></li>
                            <li><a href="{{ route('academic_programs') }}">Akademik dasturlar</a></li>
                            <li><a href="{{ route('academic_login') }}">Akademik login</a></li>
                            <li><a href="{{ route('lhcc_booking') }}">LHCC bronlash portali</a></li>
                            <li><a href="{{ route('academic_docs_request') }}">Akademik hujjatlarni so‘rov
                                    portali</a></li>
                            <li><a href="{{ route('research_awards') }}">Tadqiqot mukofot portali</a></li>
                        </ul>
                    </li>

                    <!-- Administratsiya -->
                    <li class="dropdown">
                        <a href="#"><span>Administratsiya</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('director') }}">Direktor</a></li>
                            <li><a href="{{ route('rector') }}">Rektor</a></li>
                            <li><a href="{{ route('vice_rectors') }}">Prorektorlar</a></li>
                            <li><a href="{{ route('deans') }}">Dekan va dekan o‘rinbosarlari</a></li>
                            <li><a href="{{ route('department_head') }}">Kafedra mudiri</a></li>
                            <li><a href="{{ route('professors') }}">Professorlar</a></li>
                            <li><a href="{{ route('all_teachers') }}">Barcha o‘qituvchilar</a></li>
                            <li><a href="{{ route('registrar_office') }}">Registrator ofisi</a></li>
                        </ul>
                    </li>

                    <!-- O'quv Binolari -->
                    <li class="dropdown">
                        <a href="#"><span>O'quv Binolari</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('premium_club') }}">Talabalar premium klubi</a></li>
                            <li><a href="{{ route('locations') }}">Joylashuvlar</a></li>
                            <li><a href="{{ route('faculties') }}">Fakultetlar</a></li>
                            <li><a href="{{ route('faq') }}">Eng ko'p beriladigan savollar</a></li>
                            <li><a href="{{ route('student_residence') }}">Talabalar turar joylari</a></li>
                            <li><a href="{{ route('temporary_apartments') }}">Vaqtincha yashash uchun
                                    xonadonlar (Kvartira)</a></li>
                            <li><a href="{{ route('sports') }}">Sport</a></li>
                        </ul>
                    </li>

                    {{-- <!-- Dekanatlar -->
                    <li class="dropdown">
                        <a href="#"><span>Dekanatlar</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('decanat') }}">Dekanat</a></li>
                            <li><a href="{{ route('bachelor_admission') }}">Bakalavr</a></li>
                            <li><a href="{{ route('master_admission') }}">Magistratura</a></li>
                            <li><a href="{{ route('phd_admission') }}">Phd</a></li>


                        </ul>
                    </li> --}}

                    <!-- Kerakli manbalar -->
                    <li class="dropdown">
                        <a href="#"><span>Kerakli manbalar</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('resources') }}">Resurslar</a></li>
                            <li><a href="{{ route('library') }}">Kutubxona</a></li>
                            <li><a href="{{ route('alumni') }}">Bitiruvchilar uchun</a></li>
                            <li><a href="{{ route('health_service') }}">Sog‘liqni saqlash xizmati</a></li>
                            <li><a href="{{ route('internal_committees') }}">Ichki qo‘mitalar</a></li>
                            <li><a href="{{ route('administration') }}">Ma’muriy bo‘lim</a></li>
                            <li><a href="{{ route('initiatives_funds') }}">Tashabbuslar va jamg‘armalar</a>
                            </li>
                            <li><a href="{{ route('grants_awards') }}">Grantlar va mukofotlar</a></li>
                        </ul>
                    </li>

                    <!-- Qabul yili -->
                    {{-- <li class="dropdown">
                        <a href="#"><span>Qabul {{ \Carbon\Carbon::now()->year }}</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="https://qabul.kuaf.uz/">Qabul Bakalavr</a></li>
                            <li><a href="https://qabul.kuaf.uz/">Qabul Magistr</a></li>
                            <li><a href="https://qabul.kuaf.uz/">Qabul PHD</a></li>
                        </ul>
                    </li> --}}




                    <!-- Admin Dashboard -->
                    @role('Super Admin|Director|Dekan|Registrator|Admin')
                        <li><a href="{{ route('dashboard') }}" class="text-danger">{{ __('Admin Dashboard') }}</a></li>
                    @endrole


                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>  
    </header>
    <main>
        @yield('content')
    </main>
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>
    <footer id="footer" class="footer position-relative light-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">College</span>
                    </a>
                    <div class="pt-3 footer-contact">
                        <p>A108 Adam Street</p>
                        <p>New York, NY 535022</p>
                        <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
                        <p><strong>Email:</strong> <span>info@example.com</span></p>
                    </div>
                    <div class="mt-4 social-links d-flex">
                        <a href=""><i class="bi bi-twitter-x"></i></a>
                        <a href=""><i class="bi bi-facebook"></i></a>
                        <a href=""><i class="bi bi-instagram"></i></a>
                        <a href=""><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Terms of service</a></li>
                        <li><a href="#">Privacy policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#">Web Design</a></li>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Product Management</a></li>
                        <li><a href="#">Marketing</a></li>
                        <li><a href="#">Graphic Design</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Hic solutasetp</h4>
                    <ul>
                        <li><a href="#">Molestiae accusamus iure</a></li>
                        <li><a href="#">Excepturi dignissimos</a></li>
                        <li><a href="#">Suscipit distinctio</a></li>
                        <li><a href="#">Dilecta</a></li>
                        <li><a href="#">Sit quas consectetur</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Nobis illum</h4>
                    <ul>
                        <li><a href="#">Ipsam</a></li>
                        <li><a href="#">Laudantium dolorum</a></li>
                        <li><a href="#">Dinera</a></li>
                        <li><a href="#">Trodelas</a></li>
                        <li><a href="#">Flexo</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="container mt-4 text-center copyright">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">MyWebsite</strong> <span>All Rights
                    Reserved</span></p>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you've purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
            </div>
        </div>

    </footer>


    <div id="preloader"></div>

    <script src="{{ asset('Front-end/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('Front-end/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('Front-end/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('Front-end/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('Front-end/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('Front-end/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('Front-end/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('Front-end/assets/js/main.js') }}"></script>

    @include('sweetalert::alert')

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: '{{ __('Error!') }}',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonText: 'OK'
            });
        </script>
    @endif
</body>

</html>
