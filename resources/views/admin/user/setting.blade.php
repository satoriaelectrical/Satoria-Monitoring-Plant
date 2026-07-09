@extends('layouts.app')

@section('container')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Account Settings /</span> Account</h4>

            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-pills flex-column flex-md-row mb-3">
                        <li class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
                            <form action="{{ route('profile') }}" method="GET">
                                <input type="hidden" value="{{ $user->id }}" name="idData">
                                <button class="nav-link " type="submit"><i class="bx bx-user me-1"></i> Account</button>
                            </form>
                        </li>
                        <li class="nav-item {{ Request::is('setting') ? 'active' : '' }}">
                            <form action="{{ route('setting') }}" method="GET">
                                <input type="hidden" value="{{ $user->id }}" name="idData">
                                <button class="nav-link active" type="submit"><i class="bx bx-lock"></i> Settings</button>
                            </form>
                        </li>
                    </ul>

                    <div class="card mb-4">
                        <h5 class="card-header">Change Password</h5>
                        <!-- Account -->
                        <hr class="my-0" />
                        <div class="card-body">
                            <form id="formAccountSettings" method="POST" action="{{ route('password-update') }}">
                                @csrf
                                <input type="hidden" name="idData" value="{{$user->id}}">
                                <!-- change password -->
                                <div class="col-md-6">
                                    <div class="card mb-4">
                                        <div class="mb-3 col-12 mb-0">
                                            <div class="alert alert-secondary">
                                                <h6 class="alert-heading fw-bold mb-1">Persyaratan Password:</h6>
                                                <ul>
                                                    <li class="mb-0">Minimal 4 karakter - semakin panjang semakin baik</li>
                                                </ul>
                                            </div>
                                        </div>

                                        @if(!(session()->get('userAdAdmin')) ||  \Illuminate\Support\Facades\Auth::getUser()->id == $user->id)
                                            <div class="form-password-toggle">
                                                <label class="form-label" for="passwordLama">Password lama</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="password" class="form-control @error('passwordLama') is-invalid @enderror" id="passwordLama" name="passwordLama" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="passwordLama" />
                                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                                </div>
                                                @error('passwordLama')
                                                <div class="invalid-feedback text-danger">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        @endif
                                        <br>
                                        <div class="form-password-toggle">
                                            <label class="form-label" for="passwordBaru">Password baru</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" class="form-control @error('passwordBaru') is-invalid @enderror" id="passwordBaru" name="passwordBaru" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="passwordBaru" />
                                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                            </div>
                                            @error('passwordBaru')
                                            <div class="invalid-feedback text-danger">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <br>
                                        <div class="form-password-toggle">
                                            <label class="form-label" for="confirmPassword">Konfirmasi Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" class="form-control @error('confirmPassword') is-invalid @enderror" id="confirmPassword" name="confirmPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="confirmPassword" />
                                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                            </div>
                                            @error('confirmPassword')
                                            <div class="invalid-feedback text-danger">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-primary me-2">Simpan perubahan</button>
                                            <button type="reset" class="btn btn-outline-secondary">Batal</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /Account -->
                    </div>
                </div>
            </div>
        </div>
        <!-- / Content -->
    </div>

    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-relative">
        <!-- Position it -->
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            @if (session('error'))
                <div class="toast align-items-center text-bg-danger bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" id="errorToast">
                    <div class="d-flex">
                        <div class="toast-body">
                            {{ session('error') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="toast align-items-center text-bg-success bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" id="statusToast">
                    <div class="d-flex">
                        <div class="toast-body">
                            {{ session('status') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        $(document).ready(function() {
            if ($('#errorToast').length) {
                var errorToast = new bootstrap.Toast($('#errorToast')[0]);
                errorToast.show();
            }

            if ($('#statusToast').length) {
                var statusToast = new bootstrap.Toast($('#statusToast')[0]);
                statusToast.show();
            }
        });
    </script>
@endsection
