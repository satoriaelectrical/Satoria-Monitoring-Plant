@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Monitoring /</span> Device Manager</h4>
            
            <div class="row mb-2">
                <div class="col">
                    <a href="{{ route('device-add') }}" class="btn btn-primary shadow px-5 rounded-pill mb-3">
                        <i class="fas fa-plus"></i> Tambah Device
                    </a>
                </div>
            </div>
            <div class="mb-3 col-12 mb-0">
                <div class="alert alert-info">
                    <h6 class="alert-heading fw-bold mb-1">Pengaturan Device Manager !!</h6>
                    <p class="mb-0">save data tidak penting itu hanya mengindikasikan bahwa kami (developer) datanya di save berdasarkan save data tapi di website</p>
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
                                        <th>Line</th>
                                        <th>Link</th>
                                        <th>TableName</th>
                                        <th>Save Data</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach($data as $list => $dat)
                                        <tr>
                                            <td>{{$list}}</td>
                                            <td>{{$dat->device}}</td>
                                            <td>{{$dat->line}}</td>
                                            <td>{{route('receiver',["line"=>$dat->line,"device"=>$dat->device])}}</td>
                                            <td>{{$dat->tableName}}</td>
                                            <td>{{$dat->savedata}}</td>
                                            <td><form action="{{ route('device-edit') }}" method="GET">
                                                    <input type="hidden" value="{{ $dat->id }}" name="idData">
                                                    <button class="btn btn-info" type="submit"><i
                                                            class='bx bxs-edit'></i></button>
                                                </form></td>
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
