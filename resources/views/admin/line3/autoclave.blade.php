@extends('layouts.app')

@section('container')
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <!--Under Maintenance -->
            <div class="container-xxl container-p-y">
                <h4 class="fw-bold  mb-4"><span class="text-muted fw-light">Pharma 3 /</span> Autoclave</h4>
                <div class="misc-wrapper">
                    <h2 class="mb-2 mx-2">Under Maintenance!</h2>
                    <p class="mb-4 mx-2">Sorry for the inconvenience but we're performing some maintenance at the moment</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
                    <div class="mt-4">
                        <img src="{{ asset('assets/img/illustrations/girl-doing-yoga-light.png') }}"
                            alt="girl-doing-yoga-light" width="500" class="img-fluid"
                            data-app-dark-img="{{ asset('assets/img/illustrations/girl-doing-yoga-dark.png') }}"
                            data-app-light-img="{{ asset('assets/img/illustrations/girl-doing-yoga-dark.png') }}" />
                    </div>
                </div>
            </div>
            <!-- /Under Maintenance -->

        </div>
    </div>
@endsection
