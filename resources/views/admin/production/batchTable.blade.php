@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col">
                    <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Production/</span> Batch Manajer</h4>
                    <div class="card mb-2">
                        <h4 class="text-bg-info ps-3 pt-3">Batch Manager {{ strtoupper($config['line']) }}</h4>
                        <form class="col-12 pb-4 pe-2 ps-2" action="{{ route('BatchInputFormPost') }}" method="POST" onsubmit="return formSubmittedOneTime()">
                            <div class="input-group">
                                @csrf
                                <input type="hidden" value="{{ $config['line'] }}" name="line">
                                <input type="text" class="form-control rounded" placeholder="Masukkan No Batch" aria-label="Masukkan No Batch" aria-describedby="batchInput" name="batchName" />
                                <input type="submit" class="btn btn-primary" id="batchInput" />
                                <div class="btn btn-primary ps-4 pe-4" id="batchLoading" readonly hidden><i class='bx bx-loader-alt bx-spin' ></i></div>
                            </div>
                        </form>
                    </div>
                    <!-- Hoverable Table rows -->
                    <div class="card">
                        <div class="table-responsive text-nowrap p-3">
                            <table class="table table-hover dataTable" id="dataTable">
                                <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Id Batch</th>
                                    <th>No batch</th>
                                    <th>Created At</th>
                                    <th>Blowing</th>
                                    <th>Filling</th>
                                    <th>Autoclave</th>
                                    <th>Status Form C</th>
                                    <th>Hasil Baik</th>
                                    <th>Autoclave A</th>
                                    <th>Visual Inspect</th>
                                    <th>Packaging</th>
                                    <th>Status Form F</th>
                                    <th>Finished Good</th>
                                    <th>Total Downtime C</th>
                                    <th>Total Downtime F</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                @foreach($config['batchList'] as $index => $batch)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ 'BC'.sprintf('%04d', $batch->id) }}</td>
                                        <td>{{ $batch->batch }}</td>
                                        <td>{{ $batch->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            @if($batch->blowing)
                                                <span class="badge bg-success py-1" data-bs-toggle="tooltip" title="Blowing completed">
                                                    <i class="bx bx-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-warning py-1" data-bs-toggle="tooltip" title="Blowing pending">
                                                    <i class="bx bx-time"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->filling)
                                                <span class="badge bg-success py-1" data-bs-toggle="tooltip" title="Filling completed">
                                                    <i class="bx bx-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-warning py-1" data-bs-toggle="tooltip" title="Filling pending">
                                                    <i class="bx bx-time"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->autoclaveb)
                                                <span class="badge bg-success py-1" data-bs-toggle="tooltip" title="Autoclave completed">
                                                    <i class="bx bx-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-warning py-1" data-bs-toggle="tooltip" title="Autoclave pending">
                                                    <i class="bx bx-time"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->formc === 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($batch->formc === 'submit')
                                                <span class="badge bg-success">Submit</span>
                                            @endif
                                        </td>
                                        <td>{{$batch->hasilbaikc}}</td>
                                        <td>
                                            @if($batch->autoclavea)
                                                <span class="badge bg-success py-1" data-bs-toggle="tooltip" title="Autoclave After completed">
                                                    <i class="bx bx-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-warning py-1" data-bs-toggle="tooltip" title="Autoclave After pending">
                                                    <i class="bx bx-time"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->visualinspect)
                                                <span class="badge bg-success py-1" data-bs-toggle="tooltip" title="Visual Inspect completed">
                                                    <i class="bx bx-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-warning py-1" data-bs-toggle="tooltip" title="Visual Inspect pending">
                                                    <i class="bx bx-time"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->packaging)
                                                <span class="badge bg-success py-1" data-bs-toggle="tooltip" title="Packaging completed">
                                                    <i class="bx bx-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-warning py-1" data-bs-toggle="tooltip" title="Packaging pending">
                                                    <i class="bx bx-time"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->formf === 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($batch->formf === 'submit')
                                                <span class="badge bg-success">Submit</span>
                                            @endif
                                        </td>
                                        <td>{{$batch->finishedgood}}</td>
                                        <td>{{ $batch->totaldowntimec }}</td>
                                        <td>{{ $batch->totaldowntimef }}</td>
                                        <td>
                                            <form action="{{ route('BatchInputFormPost') }}" method="POST" class="d-inline" onsubmit="return confirm('Data akan dihapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" value="{{ $batch->id }}" name="id">
                                                <button type="submit" class="btn btn-danger p-1">
                                                    <i class="bx bx-trash bx-xs"></i>
                                                </button>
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
            <!-- Success Toast -->
            <div id="successToast" class="toast align-items-center bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        @if (session()->has('success'))
                            {{ session('success') }}
                        @endif
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
            <!-- Error Toast -->
            <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        @if (session()->has('errors'))
                            {{ session('errors')->first() }}
                        @endif
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        function formSubmittedOneTime() {
            var submitButton = $('#batchInput');
            submitButton.attr('hidden', true);
            $('#batchLoading').removeAttr('hidden')
        }

        $(document).ready(function () {
            $('#dataTable').dataTable();

            @if (session()->has('success'))
            var successToast = new bootstrap.Toast($('#successToast')[0]);
            successToast.show();
            @endif

            @if (session()->has('errors'))
            var errorToast = new bootstrap.Toast($('#errorToast')[0]);
            errorToast.show();
            @endif

            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            $('form').on('submit', function() {
                if (this.checkValidity()) {
                    window.location.reload();
                }
            });
        });
    </script>

@endsection
