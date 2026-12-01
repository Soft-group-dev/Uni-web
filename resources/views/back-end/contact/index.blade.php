@extends('back-end.dashboard.master')
@section('content')
    <main class="admin-main">
        <div class="container-fluid p-4 p-lg-5">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Contact Messages</h1>
                    <p class="text-muted mb-0">Review and manage incoming messages.</p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Refresh data">
                        <i class="bi bi-arrow-clockwise icon-hover"></i>
                    </button>
                </div>
            </div>

            <!-- Messages Table -->
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Incoming Messages</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Id</th>
                                            <th>Ism</th>
                                            <th>Tel</th>
                                            <th>Xabar</th>
                                            <th>Status</th>
                                            <th>Message</th>
                                            <th>Update</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($contacts as $contact)
                                            <tr>
                                                <td>{{ $contact->id }}</td>
                                                <td>{{ $contact->name }}</td>
                                                <td>{{ $contact->phone }}</td>
                                                <td>{{ Str::limit($contact->message, 50) }}</td>
                                                <td>
                                                    <form action="{{ route('admin.contacts.updateStatus', $contact->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="status" class="form-select form-select-sm">
                                                            <option value="Qabul qilindi" {{ $contact->status == 'Qabul qilindi' ? 'selected' : '' }}>Qabul qilindi</option>
                                                            <option value="Rad etildi" {{ $contact->status == 'Rad etildi' ? 'selected' : '' }}>Rad etildi</option>
                                                        </select>
                                                </td>
                                                <td>
                                                    <textarea name="short_message" cols="20" rows="6"></textarea>
                                                </td>
                                                <td>
                                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="mt-10 text-center">
                                    {{ $contacts->links('pagination::simple-tailwind') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Processed Messages -->
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Processed Messages</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Id</th>
                                            <th>Ism</th>
                                            <th>Tel</th>
                                            <th>Xabar</th>
                                            <th>Status</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($RespondedContact as $contact)
                                            <tr>
                                                <td>{{ $contact->id }}</td>
                                                <td>{{ $contact->name }}</td>
                                                <td>{{ $contact->phone }}</td>
                                                <td>{{ Str::limit($contact->message, 50) }}</td>
                                                <td>
                                                    <select class="form-select form-select-sm" disabled>
                                                        <option {{ $contact->status == 'Qabul qilindi' ? 'selected' : '' }}>Qabul qilindi</option>
                                                        <option {{ $contact->status == 'Rad etildi' ? 'selected' : '' }}>Rad etildi</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <textarea cols="20" rows="6" disabled>{{ $contact->short_message }}</textarea>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="mt-10 text-center">
                                    {{ $RespondedContact->links('pagination::simple-tailwind') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
