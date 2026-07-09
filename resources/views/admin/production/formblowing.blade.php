@extends('layouts.app')

@section('container')
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Production /</span> Pharma {{ strtoupper($config['line']) }}</h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- Account -->
                        <hr class="my-0" />
                        <div class="card-body">
                            <!-- Text alignment -->
                            <div class="d-flex justify-content-between">
                                <h3 class="mb-3 text-primary">Blowing {{strtoupper($config['line'])}}</h3>
                                <small class="text-muted float-end">Satoria Aneka</small>
                            </div>
                            <!-- Text alignment -->
                            <form id="formAccountSettings" method="POST" action="{{ route('formBlowingPost') }}" onsubmit="return revalidateForm()">
                                @csrf
                                <input type="hidden" value="{{ $config['line'] }}" name="line">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input class="form-control @error('tanggal') is-invalid @enderror" type="date" id="tanggal" name="tanggal" autofocus />
                                        @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="nobatch" class="form-label">No Batch</label>
                                        <select class="form-select @error('nobatch') is-invalid @enderror" id="nobatch" name="nobatch" aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih No Batch</option>
                                            @foreach($config['batchList'] as $bl)
                                                <option value="{{ $bl->id }}">{{ $bl->batch }}</option>
                                            @endforeach
                                        </select>
                                        @error('nobatch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="grup" class="form-label">Grup</label>
                                        <select class="form-select @error('grup') is-invalid @enderror" id="grup" name="grup" aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih Grup</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                        @error('grup')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="shift" class="form-label">Shift</label>
                                        <select class="form-select @error('shift') is-invalid @enderror" id="shift" name="shift" aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih Shift</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        @error('shift')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="start" class="form-label">Start (HH.mm)</label>
                                        <div class="input-group">
                                            <input type="time" class="form-control @error('start') is-invalid @enderror" id="start" name="start" aria-describedby="button-addon1" required />
                                            <button class="btn btn-outline-primary" type="button" id="generateStart">Generate</button>
                                        </div>
                                        @error('start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="end" class="form-label">End (HH.mm)</label>
                                        <div class="input-group">
                                            <input type="time" class="form-control @error('end') is-invalid @enderror" id="end" name="end" aria-describedby="button-addon2" required/>
                                            <button class="btn btn-outline-primary" type="button" id="generateEnd">Generate</button>
                                        </div>
                                        @error('end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="durasitotal" class="form-label">Durasi Total (HH.mm)</label>
                                        <input class="form-control @error('durasitotal') is-invalid @enderror" type="time" id="durasitotal" name="durasitotal" readonly />
                                        @error('durasitotal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="counterpreform" class="form-label">Counter Preform</label>
                                        <input class="form-control @error('counterpreform') is-invalid @enderror" type="number" id="counterpreform" name="counterpreform" placeholder="Enter Counter Preform (Wajib)" required/>
                                        @error('counterpreform')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="counterblow" class="form-label">Counter Blow</label>
                                        <input class="form-control @error('counterblow') is-invalid @enderror" type="number" id="counterblow" name="counterblow" placeholder="Enter Counter Blow (Wajib)" required/>
                                        @error('counterblow')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="rejectpreform" class="form-label">Reject Preform</label>
                                        <input class="form-control @error('rejectpreform') is-invalid @enderror" readonly type="number" id="rejectpreform" name="rejectpreform" placeholder="Enter Reject Preform (Opsional)" />
                                        @error('rejectpreform')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="sampelipc" class="form-label">Sample IPC</label>
                                        <input class="form-control @error('sampelipc') is-invalid @enderror" type="number" id="sampelipc" name="sampelipc" placeholder="Enter Sample IPC (Wajib)" />
                                        @error('sampelipc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="komentar" class="form-label">Note</label>
                                        <textarea class="form-control @error('komentar') is-invalid @enderror" id="komentar" name="komentar" placeholder="Enter Note (Opsional)"></textarea>
                                        @error('komentar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2" id="batchInput">Save Changes</button>
                                        <div class="btn btn-primary" id="batchLoading" readonly hidden><i class='bx bx-loader-alt bx-spin'></i></div>
                                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /Account -->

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

                    </div>
                </div>
            </div>

        </div>
    </div>


    <script type="text/javascript">
        function revalidateForm() {
            let isValid = true;
            const form = $('#formAccountSettings');
            const inputs = form.find('input, select, textarea');

            inputs.each(function() {
                const input = $(this);
                if (input.prop('required') && !input.val()) {
                    isValid = false;
                    input.addClass('is-invalid');
                } else {
                    input.removeClass('is-invalid');
                }
            });

            if (isValid) {
                $('#batchInput').attr('hidden', true);
                $('#batchLoading').removeAttr('hidden');
                form[0].submit(); // Submit form manually if validation is successful
            }

            return false; // Prevent default form submission
        }

        $(document).ready(function() {
            @if (session()->has('success'))
            var successToast = new bootstrap.Toast($('#successToast')[0]);
            successToast.show();
            @endif

            @if (session()->has('errors'))
            var errorToast = new bootstrap.Toast($('#errorToast')[0]);
            errorToast.show();
            @endif
            // Set the current date in the tanggal field
            const today = new Date().toISOString().split('T')[0];
            $('#tanggal').val(today);

            // Generate current time function
            function generateCurrentTime() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                return `${hours}:${minutes}`;
            }

            // Set the current time for the start field when the generate button is clicked
            $('#generateStart').on('click', function() {
                const currentTime = generateCurrentTime();
                $('#start').val(currentTime);
                calculateDuration();
            });

            // Set the current time for the end field when the generate button is clicked
            $('#generateEnd').on('click', function() {
                const currentTime = generateCurrentTime();
                $('#end').val(currentTime);
                calculateDuration();
            });

            // Calculate duration based on end and start times
            function calculateDuration() {
                const startTime = $('#start').val();
                const endTime = $('#end').val();
                if (startTime && endTime) {
                    const [startHours, startMinutes] = startTime.split(':').map(Number);
                    const [endHours, endMinutes] = endTime.split(':').map(Number);

                    let durationHours = endHours - startHours;
                    let durationMinutes = endMinutes - startMinutes;

                    if (durationMinutes < 0) {
                        durationMinutes += 60;
                        durationHours -= 1;
                    }

                    if (durationHours < 0) {
                        durationHours += 24;
                    }

                    const duration =
                        `${String(durationHours).padStart(2, '0')}:${String(durationMinutes).padStart(2, '0')}`;
                    $('#durasitotal').val(duration);
                }
            }

            function calculateRejectPreform() {
                const counterPreform = parseInt($('#counterpreform').val(), 10) || 0;
                const counterBlow = parseInt($('#counterblow').val(), 10) || 0;
                const rejectPreform = counterPreform - counterBlow;
                $('#rejectpreform').val(rejectPreform >= 0 ? rejectPreform : 0);
            }

            // Add event listeners
            $('#counterpreform, #counterblow').on('change', calculateRejectPreform);

            // Add event listeners to recalculate duration when start or end times change
            $('#start').on('change', calculateDuration);
            $('#end').on('change', calculateDuration);
        });
    </script>
@endsection
