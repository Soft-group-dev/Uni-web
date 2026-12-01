<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>

    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Modern Bootstrap 5 Admin Template - Clean, responsive dashboard">
    <meta name="keywords" content="bootstrap, admin, dashboard, template, modern, responsive">
    <meta name="author" content="Bootstrap Admin Template">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Modern Bootstrap Admin Template">
    <meta property="og:description" content="Clean and modern admin dashboard template built with Bootstrap 5">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('Back-end/assets/favicon-CvUZKS4z.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('Back-end/assets/favicon-B_cwPWBd.png') }}">

    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Bootstrap CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    {{-- SweetAlert JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Title -->
    <title>Dashboard - Modern Bootstrap Admin</title>

    <!-- Theme Color -->
    <meta name="theme-color" content="#6366f1">

    <!-- PWA Manifest -->
    <link rel="stylesheet" href="{{ asset('Back-end/assets/main-D9K-blpF.css') }}">

    <link rel="manifest" href="{{ asset('Back-end/assets/manifest-DTaoG9pG.json') }}">
    <script type="module" crossorigin src="{{ asset('Back-end/assets/main-BPhDq89w.js') }}"></script>

</head>

<body data-page="dashboard" class="admin-layout">
    <!-- Loading Screen -->
    <div id="loading-screen" class="loading-screen">
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>


    <!-- Main Wrapper -->
    <div class="admin-wrapper" id="admin-wrapper">

        <!-- Header -->
        <header class="admin-header">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <!-- Logo/Brand - Now first on the left -->
                    <a class="navbar-brand d-flex align-items-center" href="">
                       
                        <h1 class="h4 mb-0 fw-bold text-primary">Kuaf Admin</h1>
                    </a>



                    <!-- Right Side Icons -->
                    <div class="navbar-nav flex-row">

                        <div x-data="themeSwitch">
                            <button class="btn btn-outline-secondary me-2" type="button" @click="toggle()"
                                data-bs-toggle="tooltip" data-bs-placement="bottom" title="Toggle theme">
                                <i class="bi bi-sun-fill" x-show="currentTheme === 'light'"></i>
                                <i class="bi bi-moon-fill" x-show="currentTheme === 'dark'"></i>
                            </button>
                        </div>
                        <!-- Fullscreen Toggle -->
                        <button class="btn btn-outline-secondary me-2" type="button" data-fullscreen-toggle
                            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Toggle fullscreen">
                            <i class="bi bi-arrows-fullscreen icon-hover"></i>
                        </button>


                        @php
                            $user = Auth::user();
                            $unread = $user->unreadNotifications()->count();
                            $notifications = $user->notifications()->latest()->get();
                        @endphp

                        <!-- Notifications Dropdown -->
                        <div class="dropdown me-2">
                            <button class="btn btn-outline-secondary position-relative" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-bell"></i>
                                @if ($unread > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unread }}
                                    </span>
                                @endif
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end p-2"
                                style="width: 300px; max-height: 400px; overflow-y: auto;">
                                <li>
                                    <h6 class="dropdown-header">Notifications</h6>
                                </li>

                                @forelse ($notifications as $notification)
                                    <li>
                                        <a class="dropdown-item d-flex flex-column text-truncate"
                                            style="white-space: normal; word-break: break-word;"
                                            href="{{ route('notifications.read', $notification->id) }}">

                                            <span class="fw-bold" title="{{ $notification->data['message'] }}">
                                                {{ $notification->data['message'] ?? 'Xabar mavjud emas' }}
                                            </span>
                                            <small
                                                class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>

                                            @if (!$notification->read_at)
                                                <span class="badge bg-success mt-1">Yangi</span>
                                            @else
                                                <span class="badge bg-secondary mt-1">O‘qilgan</span>
                                            @endif
                                        </a>
                                    </li>
                                @empty
                                    <li class="dropdown-item text-center text-muted">Hozircha xabar yo‘q</li>
                                @endforelse

                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-center text-primary"
                                        href="{{ route('notifications.index') }}">Barchasini ko‘rish</a></li>
                            </ul>
                        </div>


                        <!-- User Menu -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary d-flex align-items-center" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="data:image/svg+xml,%3csvg%20width='32'%20height='32'%20viewBox='0%200%2032%2032'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3c!--%20Background%20circle%20--%3e%3ccircle%20cx='16'%20cy='16'%20r='16'%20fill='url(%23avatarGradient)'/%3e%3c!--%20Person%20silhouette%20--%3e%3cg%20fill='white'%20opacity='0.9'%3e%3c!--%20Head%20--%3e%3ccircle%20cx='16'%20cy='12'%20r='5'/%3e%3c!--%20Body%20--%3e%3cpath%20d='M16%2018c-5.5%200-10%202.5-10%207v1h20v-1c0-4.5-4.5-7-10-7z'/%3e%3c/g%3e%3c!--%20Subtle%20border%20--%3e%3ccircle%20cx='16'%20cy='16'%20r='15.5'%20fill='none'%20stroke='rgba(255,255,255,0.2)'%20stroke-width='1'/%3e%3c!--%20Gradient%20definition%20--%3e%3cdefs%3e%3clinearGradient%20id='avatarGradient'%20x1='0%25'%20y1='0%25'%20x2='100%25'%20y2='100%25'%3e%3cstop%20offset='0%25'%20style='stop-color:%236b7280;stop-opacity:1'%20/%3e%3cstop%20offset='100%25'%20style='stop-color:%234b5563;stop-opacity:1'%20/%3e%3c/linearGradient%3e%3c/defs%3e%3c/svg%3e"
                                    alt="User Avatar" width="24" height="24" class="rounded-circle me-2">
                                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                                <i class="bi bi-chevron-down ms-1"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i
                                            class="bi bi-person me-2"></i>Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider">


                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        @method('POST')
                                <li><button type="submit" class="dropdown-item"><i
                                            class="bi bi-box-arrow-right me-2"></i>Logout</a></li></button>
                                </form>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="admin-sidebar">
            <div class="sidebar-content">
                <nav class="sidebar-nav">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('grant.*') ? 'active' : '' }}"
                                href="{{ route('grant.index') }}">
                                <i class="bi bi-chat-dots"></i>
                                <span>Grant uchun arizalar</span>
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $notStatusGrantApp }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}"
                                href="{{ route('news.index') }}">
                                <i class="bi bi-book"></i>
                                <span>Yangiliklar</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('ustoz.*') ? 'active' : '' }}"
                                href="{{ route('ustoz.index') }}">
                                <i class="bi bi-person"></i>
                                <span>Ustozlar</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('faculties.*') ? 'active' : '' }}"
                                href="{{ route('faculties.index') }}">
                                <i class="bi bi-bag-check"></i>
                                <span>Yo'nalishlar</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('facultys.*') ? 'active' : '' }}"
                                href="{{ route('facultys.index') }}">
                                <i class="bi bi-bag-check"></i>
                                <span>Fakultetlar</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                                href="{{ route('courses.index') }}">
                                <i class="bi bi-bag-check"></i>
                                <span>Qo'shimcha Kurslar</span>
                            </a>
                        </li>

                        @php
                            $notStatusContact = App\Models\Contact::whereNull('status')->count();
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('index.contact') ? 'active' : '' }}"
                                href="{{ route('index.contact') }}">
                                <i class="bi bi-chat-dots"></i>
                                <span>Murojatlar</span>
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $notStatusContact }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}"
                                href="{{ route('events.index') }}">
                                <i class="bi bi-calendar-event"></i>
                                <span>Events</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('event.registrations.index') ? 'active' : '' }}"
                                href="{{ route('event.registrations.index') }}">
                                <i class="bi bi-calendar-event"></i>
                                <span>Tadbirlar uchunariza</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                href="{{ route('users.index') }}">
                                <i class="bi bi-person"></i>
                                <span>Admin qo'shish</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dormitory.index') ? 'active' : '' }}"
                                href="{{ route('dormitory.index') }}">
                                <i class="bi bi-house"></i>
                                <span>Talabalar turar joyi qo'shish</span>
                            </a>
                        </li>
                        @php
                            use App\Models\DormitoryApp;
                            $DormitoryAppCount = DormitoryApp::where('status', 'pending')->count();
                        @endphp


                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dormitory.app') ? 'active' : '' }}"
                                href="{{ route('dormitory.app') }}">
                                <i class="bi bi-chat-dots"></i>
                                <span>TTJ uchun arizalar</span>
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $DormitoryAppCount }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('campuses.*') ? 'active' : '' }}"
                                href="{{ route('campuses.index') }}">
                                <i class="bi bi-building-check"></i>
                                <span>O'quv bino qo'shish</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.notification') ? 'active' : '' }}" href="{{ route('admin.notification') }}">
                              <i class="bi bi-bell"></i>
                                <span> Notification</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Floating Hamburger Menu -->
        <button class="hamburger-menu" data-sidebar-toggle>
            <i class="bi bi-list"></i>
        </button>

        @yield('content')

        <!-- Icon Demo Modal -->
        <div class="modal fade" id="iconDemoModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-palette me-2"></i>
                            Icon System Demo
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" x-data="iconDemo">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Current Provider: <span class="badge bg-primary" x-text="currentProvider"></span>
                                </h6>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary"
                                        @click="switchProvider('bootstrap')"
                                        :class="{ 'active': currentProvider === 'bootstrap' }">
                                        Bootstrap Icons
                                    </button>
                                    <button type="button" class="btn btn-outline-primary"
                                        @click="switchProvider('lucide')"
                                        :class="{ 'active': currentProvider === 'lucide' }">
                                        Lucide Icons
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-3 text-center">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-speedometer2 icon-xl text-primary mb-2"></i>
                                    <br><small>Dashboard</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-people icon-xl text-success mb-2"></i>
                                    <br><small>Users</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-graph-up icon-xl text-info mb-2"></i>
                                    <br><small>Analytics</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="p-3 border rounded">
                                    <i class="bi bi-gear icon-xl text-warning mb-2"></i>
                                    <br><small>Settings</small>
                                </div>
                            </div>
                        </div>

                        <h6 class="mt-4">Icon Animations</h6>
                        <div class="row g-3">
                            <div class="col-md-3 text-center">
                                <i class="bi bi-arrow-clockwise icon-xl icon-spin text-primary"></i>
                                <br><small>Spin</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <i class="bi bi-heart icon-xl icon-pulse text-danger"></i>
                                <br><small>Pulse</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <i class="bi bi-star icon-xl icon-hover text-warning"></i>
                                <br><small>Hover Effect</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <i class="bi bi-check-circle icon-xl text-success"></i>
                                <br><small>Static</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x me-2"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Prism.js for syntax highlighting -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>

    <script>
        function copyCode(button) {
            const codeBlock = button.parentElement.querySelector('.element-code-block pre code');
            navigator.clipboard.writeText(codeBlock.textContent).then(() => {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="bi bi-check me-2"></i>Copied!';
                button.classList.add('btn-success');
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('btn-success');
                }, 2000);
            });
        }

        function copyAllCode() {
            const allCodeBlocks = document.querySelectorAll('.element-code-block pre code');
            let allCode = '';
            allCodeBlocks.forEach(block => {
                allCode += block.textContent + '\n\n';
            });
            navigator.clipboard.writeText(allCode).then(() => {
                alert('All code copied to clipboard!');
            });
        }

        function initializeSyntaxHighlighting() {
            // Initialize Prism.js highlighting
            if (typeof Prism !== 'undefined') {
                Prism.highlightAll();
            }
        }

        // Sidebar toggle
        document.addEventListener('DOMContentLoaded', () => {
            const toggleButton = document.querySelector('[data-sidebar-toggle]');
            const wrapper = document.getElementById('admin-wrapper');

            if (toggleButton && wrapper) {
                toggleButton.addEventListener('click', () => {
                    wrapper.classList.toggle('sidebar-collapsed');
                });
            }

            // Form validation
            const forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });

            // Apply syntax highlighting
            initializeSyntaxHighlighting();
        });
    </script>
    @stack('scripts')

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editors = document.querySelectorAll('#editor');
            editors.forEach(textarea => {
                ClassicEditor.create(textarea)
                    .catch(error => console.error(error));
                    
            });
        });
    
    </script>


    @include('sweetalert::alert')
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Xatolik!',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonText: 'OK'
            })
        </script>
    @endif
</body>

</html>
