@extends('back-end.dashboard.master')

@section('content')
<div class="container mt-10">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Grantlarni qidirish</h2>
            <p class="text-muted small mt-1">Grant nomi yoki holatini kiriting</p>
        </div>
        <a href="{{ route('grant.index') }}" class="btn btn-outline-primary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>Ortga qaytish
        </a>
    </div>

    {{-- Natijalar --}}
    @if ($grants->count() > 0)
          <!-- Ko‘rib chiqilgan arizalar -->
            <div class="table-responsive">
                <h4 class="mb-3 text-dark fw-bold">Ko‘rib chiqilgan arizalar</h4>
                <table class="table table-striped table-hover align-middle shadow-sm rounded">
                    <thead class="bg-dark text-white text-center">
                        <tr>
                            <th>F.I.Sh</th>
                            <th>Fakultet</th>
                            <th>Yo‘nalish</th>
                            <th>Kurs</th>
                            <th>Til daraja</th>
                            <th>Sertifikat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grants as $grant)
                            <tr>
                                <td>{{ $grant->fio }}</td>
                                <td>{{ $grant->faculty }}</td>
                                <td>{{ $grant->direction }}</td>
                                <td class="text-center">{{ $grant->course }}</td>
                                <td class="text-center">{{ $grant->lang ?? '—' }}</td>
                                <td class="text-center">
                                    @if ($grant->lang_certificate)
                                        <a href="{{ asset('storage/' . $grant->lang_certificate) }}" target="_blank"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3">Ko‘rish</a>
                                    @else
                                        <span class="badge bg-secondary">Yuklanmagan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($grant->status == 'approved')
                                        <span class="badge bg-success">Qabul qilindi</span>
                                    @elseif ($grant->status == 'rejected')
                                        <span class="badge bg-danger">Rad etildi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center">
                    {{ $grants->links('pagination::bootstrap-5') }}
                </div>
            </div>
    @else
        <div class="alert alert-info d-flex align-items-center justify-content-center gap-2 shadow-sm border-0 rounded-4 py-3" role="alert">
            <i class="bi bi-info-circle-fill fs-5"></i>
            <div class="fw-semibold">Hech qanday grant topilmadi.</div>
        </div>
    @endif
</div>

{{-- Qo‘shimcha styling --}}
<style>
    .table-row-hover:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease-in-out;
    }

    .card {
        backdrop-filter: blur(6px);
    }

    th {
        font-size: 1rem;
        letter-spacing: 0.5px;
    }

    td {
        font-size: 0.95rem;
    }
</style>
@endsection
