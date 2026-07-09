@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Monitoring /</span> User Manajement</h4>
            <div class="row mb-2">
                <div class="col">
                    <a href="{{ route('user-add') }}" class="btn btn-primary shadow px-5 rounded-pill mb-3">
                        <i class="fas fa-plus"></i> Tambah User
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <!-- Hoverable Table rows -->
                    <div class="card">
                        <div class="table-responsive text-nowrap p-3">
                            <table id="userManagerTable" class="table table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Jabatan</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($users as $index => $data)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->email }}</td>
                                            <td>{{ $data->jabatan }}</td>
                                            <td>{{ $data->type == 1 ? 'admin' : 'user' }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <form action="{{ route('profile') }}" method="GET">
                                                        <input type="hidden" value="{{ $data->id }}" name="idData">
                                                        <button class="btn btn-info" type="submit"
                                                            {{ Auth::user()->type == 1 || Auth::user()->id == $data->id ? '' : 'disabled' }}><i
                                                                class='bx bxs-edit'></i></button>
                                                    </form>
                                                    @if (\Illuminate\Support\Facades\Auth::getUser()->id != $data->id)
                                                        <form action="{{ route('profile-Delete') }}" method="POST"
                                                            class="delete-form">
                                                            @csrf
                                                            <input type="hidden" value="{{ $data->id }}"
                                                                name="idData">
                                                            <button type="button" class="btn btn-danger delete-btn"
                                                                {{ \Illuminate\Support\Facades\Auth::getUser()->type == 1 ? '' : 'disabled' }}><i
                                                                    class='bx bxs-trash'></i></button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!--/ Hoverable Table rows -->
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-relative">
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div id="successToast" class="toast align-items-center bg-success border-0" role="alert" aria-live="assertive"
                aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        User added successfully.
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Show success toast if session has 'success'
            @if (session()->has('success'))
                var toast = new bootstrap.Toast($('#successToast'));
                toast.show();
            @endif

            $('#userManagerTable').DataTable();
            // Handle delete confirmation
            $('.delete-btn').on('click', function() {
                var form = $(this).closest('form');
                if (confirm('Are you sure you want to delete this item?')) {
                    form.submit();
                } else {
                    alert('Deletion cancelled.');
                }
            });
        });
    </script>
@endsection
