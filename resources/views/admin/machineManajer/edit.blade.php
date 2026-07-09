@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Machine Manager /</span> Sub Mesin</h4>
            {{-- <div class="mb-3 col-12 mb-0">
                <div class="alert alert-info">
                    <h6 class="alert-heading fw-bold mb-1">Pengaturan Device Manager !!</h6>
                    <p class="mb-0">save data tidak penting itu hanya mengindikasikan bahwa kami (developer) datanya di save berdasarkan save data tapi di website</p>
                </div>
            </div> --}}
            <div class="row">
                <div class="col">
                    <div class="card mb-2">
                        <h4 class="text-bg-info ps-3 pt-3">Tambah Sub Mesin </h4>
                        <form class="col-12 pb-4 pe-2 ps-2" method="POST"
                              onsubmit="document.getElementById('subMesinInput').disabled = true;">
                            <div class="input-group">
                                @csrf
                                <input type="hidden" name="mesin_id" value="{{$data['mesin_id']}}">
                                <input type="text" class="form-control rounded" placeholder="Masukkan Nama Sub Mesin"
                                       aria-label="Masukkan Nama Sub Mesin" aria-describedby="batchInput"
                                       name="subMesinName"/>
                                <input type="submit" class="btn btn-primary" id="subMesinInput"/>
                            </div>
                        </form>
                    </div>
                    <!-- Hoverable Table rows -->
                    <div class="card">
                        <div class="table-responsive text-nowrap p-3">
                            <table id="userManagerTable" class="table table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Line</th>
                                        <th>Area</th>
                                        <th>Nama Sub Mesin</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                     @foreach ($data['list'] as $list => $dat)
                                    <tr>
                                        <td>{{$list}}</td>
                                        <td>{{$dat["line"]}}</td>
                                        <td>{{$dat["area"]}}</td>
                                        <td>{{$dat['mesin']}}</td>
                                        <td>
                                            <form action="{{ route('machine-edit') }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="idData" value="{{$dat["id"]}}">
                                                <input type="hidden" name="mesin_id" value="{{$data["mesin_id"]}}">
                                                <button class="btn btn-danger" type="submit"><i
                                                            class='bx bxs-trash '></i></button>
                                            </form>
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
                        <!-- The message will be dynamically inserted here -->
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
            var message = "{{ session('success') }}";
            $('#successToast .toast-body').text(message);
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
