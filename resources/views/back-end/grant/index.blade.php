@extends('back-end.dashboard.master')

@section('content')

    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">

            <!-- Sarlavha -->
            <div class="container mt-4 mb-4">




                <form action="{{ route('grant.auto') }}" method="POST" class="card shadow-sm p-4 border-0 rounded-3">
                    @csrf
                    <h5 class="fw-bold text-primary mb-3">Grantlarni avtomatik taqsimlash</h5>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="count" class="form-label fw-bold">Grant idni kiriting</label>
                            <input type="number" id="count" name="grant_id" class="form-control"
                                placeholder="Masalan: 50" required min="1">
                        </div>

                        <div class="col-md-4">
                            <label for="grant_type" class="form-label fw-bold">Grant turi</label>
                            <select name="grant_type" id="grant_type" class="form-select" required>
                                <option value="" disabled selected>Tanlang...</option>
                                <option value="100%">100% grant</option>
                                <option value="75%">75% grant</option>
                                <option value="50%">50% grant</option>
                                <option value="25%">25% grant</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">
                                <i class="bi bi-magic"></i> Taqsimlash
                            </button>
                        </div>
                    </div>
                </form>

            </div>

            <!-- Statistikalar -->
            <div class="row g-4 mb-4">

                <div class="row">
                    @foreach ($stats as $stat)
                        <div class="col-xl-3 col-lg-6 col-md-6 mt-4">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body d-flex align-items-center">
                                    <div class="stats-icon bg-dark bg-opacity-10 text-dark me-3">
                                        <i class="bi bi-award fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">{{ $stat['label'] }} lik grant da</h6>
                                        <h4 class="fw-bold">{{ $stat['count'] }} talaba</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row g-4 mb-4 mt-5">
            <div class="col-lg-6 col-12">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-header text-dark fw-bold">
                        Grant turlari bo‘yicha talabalar soni
                    </div>
                    <div class="card-body" style="height: 360px;">
                        <div id="grantTypeChart"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-12">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-header text-dark fw-bold">
                        Grant statuslari bo‘yicha taqsimot
                    </div>
                    <div class="card-body" style="height: 360px;">
                        <div id="grantStatusChart"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Qidiruv formasi -->
        <div class="row justify-content-center">
            <form method="GET" action="{{ route('grants.index') }}" class="mb-4 col-md-4">
                <div class="input-group ">
                    <input type="text" name="q" class="form-control border-dark"
                        placeholder="F.I.Sh, fakultet yoki yo‘nalish bo‘yicha qidirish..." value="{{ request('q') }}">
                    <button class="btn btn-dark" type="submit">
                        <i class="bi bi-search"></i> Qidirish
                    </button>
                    @if (request('q'))
                        <a href="{{ route('grants.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Tozalash
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <!-- Grantlar jadvali -->

        <div class="table-responsive mb-5">
            <h4 class="mb-3 text-dark fw-bold">Barcha arizalar</h4>



            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-0">
                    <!-- Grants Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>#</th>
                                    <th>F.I.Sh</th>
                                    <th>Fakultet</th>
                                    <th>Yo'nalish</th>
                                    <th>Kurs</th>
                                    <th>Telefon</th>
                                    <th>Email</th>
                                    <th>Amallar</th>
                                </tr>
                            </thead>
                            <tbody class="bg-light">
                                @forelse ($grants as $grant)
                                    <tr>
                                        <td>{{ $grant->id }}</td>
                                        <td>{{ $grant->fio }}</td>
                                        <td>{{ $grant->faculty }}</td>
                                        <td>{{ $grant->direction }}</td>
                                        <td>{{ $grant->course }}</td>
                                        <td>{{ $grant->phone }}</td>
                                        <td>{{ $grant->email }}</td>
                                        <td>
                                            @if (empty($grant->status))
                                                <!-- Edit Button -->
                                                <button class="btn btn-sm btn-outline-primary" type="button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editGrantModal{{ $grant->id }}">
                                                    <i class="bi bi-pencil-fill"></i> Edit
                                                </button>
                                            @else
                                                <!-- Grant Score va Status -->
                                                <div class="d-flex flex-column align-items-center">
                                                    <span class="fw-bold text-info">
                                                        Ball: {{ $grant->grant_score ?? '—' }}
                                                    </span>
                                                    <span
                                                        class="badge 
                                                @if ($grant->status == 'approved') bg-info
                                                @elseif($grant->status == 'rejected') bg-danger
                                                @else bg-secondary @endif">
                                                        {{ ucfirst($grant->status) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            Hozircha hech qanday ariza mavjud emas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $grants->links('pagination::bootstrap-5') }}
            </div>
        </div>


        <!-- Modals - Loop tashqarida -->
        @foreach ($grants as $grant)
            <div class="modal fade" id="editGrantModal{{ $grant->id }}" tabindex="-1"
                aria-labelledby="editGrantModalLabel{{ $grant->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Grantni tahrirlash - {{ $grant->fio }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-4">

                                {{-- REGISTRATOR FORM --}}
                                <form action="{{ route('grants.stepUpdate', $grant->id) }}" method="POST"
                                    class="border p-3 rounded-3 mb-3">
                                    @csrf
                                    @method('PUT')
                                    <h6 class="fw-bold text-primary mb-2">Registrator ma'lumotlari</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">GPA</label>
                                            <input type="number" step="0.01" name="gpa" class="form-control"
                                                value="{{ $grant->gpa ?? '' }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">NB (Absences)</label>
                                            <input type="number" name="absences" class="form-control"
                                                value="{{ $grant->absences ?? '' }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Status</label>
                                            <select name="registrar_status" class="form-select" required>
                                                <option value="">-- Tanlang --</option>
                                                <option value="approved"
                                                    {{ $grant->registrar_status == 'approved' ? 'selected' : '' }}>
                                                    Tasdiqlangan</option>
                                                <option value="rejected"
                                                    {{ $grant->registrar_status == 'rejected' ? 'selected' : '' }}>Rad
                                                    etilgan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline-success mt-3">
                                        Registrator saqlash
                                    </button>
                                </form>
                                {{-- END REGISTRATOR FORM --}}


                                {{-- ADMIN FORM --}}
                                <form action="{{ route('grants.stepUpdate', $grant->id) }}" method="POST"
                                    enctype="multipart/form-data" class="">
                                    @csrf
                                    @method('PUT')
                                    <h6 class="fw-bold text-primary mb-2">Admin ma'lumotlari</h6>

                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Til</label>
                                            <input type="text" name="lang" class="form-control"
                                                value="{{ $grant->lang ?? '' }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Sertifikat</label>
                                            <input type="file" name="lang_certificate" class="form-control" disabled>
                                            @if ($grant->lang_certificate)
                                                <small class="text-muted d-block mt-2">

                                                    <!-- Ko‘rish icon -->
                                                    <a href="{{ asset('storage/' . $grant->lang_certificate) }}"
                                                        target="_blank"
                                                        style="text-decoration: none; margin-right: 10px;">
                                                        <i class="bi bi-eye" title="Faylni ko‘rish"
                                                            style="color: blue; font-size: 22px;"></i>
                                                    </a>



                                                </small>
                                            @endif
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Status</label>
                                            <select name="admin_status" class="form-select" required>
                                                <option value="">-- Tanlang --</option>
                                                <option value="approved"
                                                    {{ $grant->admin_status == 'approved' ? 'selected' : '' }}>
                                                    Tasdiqlangan</option>
                                                <option value="rejected"
                                                    {{ $grant->admin_status == 'rejected' ? 'selected' : '' }}>
                                                    Rad etilgan</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Works</label>
                                            <textarea name="works" class="form-control" rows="2">{{ is_array($grant->works) ? implode(',', $grant->works) : $grant->works }}</textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Files</label>
                                            <input type="file" class="form-control" disabled>
                                            @if ($grant->files)
                                                <small class="text-muted d-block mt-1">
                                                    @if (is_array($grant->files))
                                                        @foreach ($grant->files as $index => $file)
                                                            <a href="{{ asset('storage/' . $file) }}" target="_blank"
                                                                class="text-primary d-block">
                                                                <i class="bi bi-file-earmark"></i> Fayl

                                                            </a>
                                                        @endforeach
                                                    @else
                                                        <a href="{{ asset('storage/' . $grant->files) }}" target="_blank"
                                                            class="text-primary">
                                                            <i class="bi bi-file-earmark"></i> Faylni ko‘rish
                                                        </a>
                                                    @endif
                                                </small>
                                            @endif
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-outline-primary mt-3">
                                        Admin saqlash
                                    </button>
                                </form>

                                @if ($grant->lang_certificate)
                                    <form action="{{ route('grant.deleteLangCertificate', $grant->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="border: none; background: none; color: red; font-size: 15px;"
                                            title="Til sertifikatini o‘chirish"
                                            onclick="return confirm('Ushbu faylni o‘chirishni xohlaysizmi?')">
                                            <i class="bi bi-trash" style="color: red; font-size: 22px;"></i> Til
                                            sertifikatini o‘chirish
                                        </button>
                                    </form>
                                @endif

                                {{-- END ADMIN FORM --}}


                                {{-- DEKAN FORM --}}
                                <form action="{{ route('grants.stepUpdate', $grant->id) }}" method="POST"
                                    class="border p-3 rounded-3">
                                    @csrf
                                    @method('PUT')
                                    <h6 class="fw-bold text-primary mb-2">Dekan ma'lumotlari</h6>

                                    @php
                                        $enabled =
                                            $grant->registrar_status == 'approved' &&
                                            $grant->admin_status == 'approved';
                                    @endphp

                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Ball (Grant score)</label>
                                            <input type="number" name="grant_score" class="form-control"
                                                value="{{ $grant->grant_score }}" {{ !$enabled ? 'disabled' : '' }}>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select" {{ !$enabled ? 'disabled' : '' }}>
                                                <option value="">-- Tanlang --</option>
                                                <option value="approved"
                                                    {{ $grant->status == 'approved' ? 'selected' : '' }}>
                                                    Qabul qilindi</option>
                                                <option value="rejected"
                                                    {{ $grant->status == 'rejected' ? 'selected' : '' }}>
                                                    Rad etildi</option>

                                            </select>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-outline-dark mt-3"
                                        {{ !$enabled ? 'disabled' : '' }}>
                                        Dekan saqlash
                                    </button>
                                </form>
                                {{-- END DEKAN FORM --}}

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach



        <!-- Ko‘rib chiqilgan arizalar -->
        <a href="{{ route('grant.export') }}" class="btn btn-success">Export Grants</a>
        <div class="table-responsive mt-5">
            <h4 class="mb-3 text-dark fw-bold">Ko‘rib chiqilgan arizalar</h4>
            <table class="table table-striped table-hover align-middle shadow-sm rounded text-center">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>#</th>
                        <th>F.I.Sh</th>
                        <th>Fakultet</th>
                        <th>Yo‘nalish</th>
                        <th>Kurs</th>
                        <th>Til daraja</th>
                        <th>Status</th>
                        <th>Ball</th>
                        <th>Grant turi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($processedGrants as $grant)
                        <tr>
                            <td>{{ $grant->id }}</td>
                            <td>{{ $grant->fio }}</td>
                            <td>{{ $grant->faculty }}</td>
                            <td>{{ $grant->direction }}</td>
                            <td>{{ $grant->course }}</td>
                            <td>{{ $grant->lang ?? '—' }}</td>
                            <td>
                                @if ($grant->status == 'approved')
                                    <span class="badge bg-success">Qabul qilindi</span>
                                @elseif ($grant->status == 'rejected')
                                    <span class="badge bg-dark">Rad etildi</span>
                                @endif
                            </td>
                            <td>{{ $grant->grant_score }}</td>
                            <td>
                                <span
                                    class="badge 
                                        @if ($grant->grant_type == '100%') bg-success
                                        @elseif($grant->grant_type == '50%') bg-info text-dark
                                        @elseif($grant->grant_type == '25%') bg-primary
                                        @else bg-secondary @endif">
                                    {{ $grant->grant_type ?? '0%' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $processedGrants->links('pagination::bootstrap-5') }}
            </div>
        </div>

        </div>
    </main>

    <script>
        window.grantChartData = {
            grantTypeLabels: @json(array_keys($grantDistribution->toArray())),
            grantTypeCounts: @json(array_values($grantDistribution->toArray())),
            grantStatusLabels: @json(array_keys($grantStatusDistribution->toArray())),
            grantStatusCounts: @json(array_values($grantStatusDistribution->toArray())),
        };
    </script>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('Back-end/assets/larapex/grant/grantChart.js') }}"></script>

@endsection
