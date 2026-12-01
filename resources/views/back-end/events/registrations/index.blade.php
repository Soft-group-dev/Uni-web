@extends('back-end.dashboard.master')

@section('content')
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Event Registrations</h1>
                    <p class="text-muted mb-0">Manage event sign-ups and confirm attendance.</p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Refresh data">
                        <i class="bi bi-arrow-clockwise icon-hover"></i>
                    </button>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="card shadow border-0">
                        <div class="card-body table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>You are</th>
                                        <th>Status</th>
                                        <th>Event</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($registrations as $index => $reg)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $reg->full_name }}</td>
                                            <td>{{ $reg->email ?? '—' }}</td>
                                            <td>{{ $reg->phone ?? '—' }}</td>
                                            <td>{{ $reg->you_are ?? '—' }}</td>
                                            <td>
                                                @if (is_null($reg->status))
                                                    <form action="{{ route('eventRegis.updateStatus', $reg->id) }}" method="POST"
                                                        class="d-flex align-items-center gap-2">
                                                        @csrf
                                                        <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                                            <option value="" selected disabled>— Select —</option>
                                                            <option value="confirmed">Confirmed</option>
                                                            <option value="cancelled">Cancelled</option>
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-check-circle"></i> Update
                                                        </button>
                                                    </form>
                                                @else
                                                    @if ($reg->status === 'confirmed')
                                                        <span class="badge bg-success px-3 py-2">Confirmed</span>
                                                    @elseif ($reg->status === 'cancelled')
                                                        <span class="badge bg-danger px-3 py-2">Cancelled</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('events.show', $reg->event_id) }}"
                                                    class="text-decoration-none fw-semibold">
                                                    {{ $reg->event->title ?? '—' }}
                                                </a>
                                            </td>
                                            <td>
                                                <form action="{{ route('event.registrations.destroy', $reg->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">No registrations found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $registrations->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
