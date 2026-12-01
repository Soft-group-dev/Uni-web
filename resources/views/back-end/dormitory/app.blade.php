@extends('back-end.dashboard.master')

@section('content')
    <div class="container mt-10">
        <h2>Talabalar arizalari</h2>

      

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Ism Familya</th>
                    <th>Fakultet</th>
                    <th>Kurs</th>
                    <th>Telefon</th>
                    <th>TTJ</th>
                    <th>Status</th>
                    <th>Amallar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $app)
                    <tr>
                        <td>{{ $app->name }}</td>
                        <td>{{ $app->faculty }}</td>
                        <td>{{ $app->course }}</td>
                        <td>{{ $app->phone }}</td>
                        <td>{{ $app->dormitory->name }}</td>
                        <td>
                            @if ($app->status == 'pending')
                                <span class="badge bg-warning">Kutilmoqda</span>
                            @elseif($app->status == 'approved')
                                <span class="badge bg-success">Qabul qilingan</span>
                            @else
                                <span class="badge bg-danger">Rad etilgan</span>
                            @endif
                        </td>
                        <td>
                            @if ($app->status == 'pending')
                                <form action="{{ route('applications.updateStatus', $app->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                                        <option value="pending" {{ $app->status == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>
                                            Approved</option>
                                        <option value="rejected" {{ $app->status == 'rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                    </select>
                                </td>
                                <td>
                                    <textarea name="message" rows="5" cols="20" placeholder="Talabaga xabar jo'natish" style="border: none"></textarea>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            @else
                                <em>-</em>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
