@extends('layouts.app')

@section('container')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tambah Machine /</span> Mesin</h4>

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- Account -->
                        <hr class="my-0"/>
                        <div class="card-body">
                            <form id="formAccountSettings" method="POST" action="{{ route('machine-post') }}">
                                @csrf
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="line" class="form-label">Line</label>
                                        <select class="form-select @error('line') is-invalid @enderror" id="line"
                                                name="line" required>
                                            <option selected disabled hidden>Pilih line</option>
                                            <option value="line1">1</option>
                                            <option value="line2">2</option>
                                            <option value="line3">3</option>
                                        </select>
                                        <label for="class" class="form-label">Kelas</label>
                                        <select class="form-select @error('line') is-invalid @enderror" id="class"
                                                name="class" required>
                                            <option value="c" selected>C</option>
                                            <option value="f">F</option>
                                        </select>
                                        @error('line')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="area" class="form-label">Area</label>
                                        <input class="form-control @error('area') is-invalid @enderror" type="text"
                                               id="area" name="area" placeholder="Masukan Nama Area..." required
                                               autofocus/>
                                        @error('area')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2">Save Changes</button>
                                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /Account -->

                        <!-- Toast Container -->
                        <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
                            <div class="toast-container">
                                <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
                                     aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body" id="errorToastMessage">
                                            Error message goes here.
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                                data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </div>

                                <div id="successToast" class="toast align-items-center bg-success border-0" role="alert"
                                     aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body" id="successToastMessage">
                                            Success message goes here.
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                                data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End of Toast Container -->

                    </div>
                </div>
            </div>
        </div>
        <!-- / Content -->
    </div>

    <script type="text/javascript">
        $(document).ready(function () {
            @if ($errors->any())
            showErrorToast(@json($errors->all()));
            @else
            showSuccessToast('Operation successful!');
            @endif// Set initial state of variable input based on selected radio button
        });

        function showErrorToast(messages) {
            if (Array.isArray(messages)) {
                messages = messages.join('<br>');
            }
            $('#errorToastMessage').html(messages);
            var toast = new bootstrap.Toast($('#errorToast'));
            toast.show();
        }

        function showSuccessToast(message) {
            $('#successToastMessage').html(message);
            var toast = new bootstrap.Toast($('#successToast'));
            toast.show();
        }
    </script>
@endsection
