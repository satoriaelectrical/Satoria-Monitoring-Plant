<!-- Sidebar -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo" style="display: flex; align-items: center; justify-content: space-between;">
        <a href="{{ route('dashboard') }}" class="app-brand-link" style="text-decoration: none; color: inherit; display: flex; align-items: center;">
            <img src="{{ asset('/assets/img/logo2.png') }}" alt="Logo Satoria Pharma" style="width: 40px; height: 40px;">
            <span class="demo menu-icon fw-bold" style="font-size: 1.5rem; font-weight: bold;">Satoria</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large d-block d-xl-none" style="font-size: 1.5rem; color: #007bff;" onclick="toggleNavbar()">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ Route::is('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link" onclick="closeNavbar()">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Pharma Lines</span>
        </li>
        <li class="menu-item {{ Route::is('blowing1img', 'blowing1statistics', 'filling1img', 'filling1statistics', 'autoclave1img', 'autoclavea2statistics', 'autoclaveb2statistics', 'visualinspek1img', 'visualinspek1statistics', 'packaging1') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-window-alt"></i>
                <div data-i18n="Account Settings">Pharma 1</div>
            </a>
            <ul class="menu-sub menu-inner py-1">
                <li class="menu-item {{ Route::is('prefrom1imgmobile','blowing1imgmobile','blowing1img', 'blowing1statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="blowing">Blowing</div>
                    </a>
                    <ul class="menu-sub">
                        @php
                            $mobile = new Detection\MobileDetect();
                            if ($mobile->isMobile()) {
                        @endphp
                        <li class="menu-item {{ request()->routeIs('prefrom1imgmobile') ? 'active' : '' }}">
                            <a href="{{ route('prefrom1imgmobile') }}" class="menu-link">
                                <div data-i18n="blowing">Image Prefrom</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('blowing1imgmobile') ? 'active' : '' }}">
                            <a href="{{ route('blowing1imgmobile') }}" class="menu-link">
                                <div data-i18n="blowing">Image Blowing</div>
                            </a>
                        </li>
                        @php
                        } else {
                        @endphp
                        <li class="menu-item {{ request()->routeIs('blowing1img') ? 'active' : '' }}">
                            <a href="{{ route('blowing1img') }}" class="menu-link">
                                <div data-i18n="blowing">Image Blowing</div>
                            </a>
                        </li>
                        @php
                        }
                        @endphp
                        <li class="menu-item {{ request()->routeIs('blowing1statistics') ? 'active' : '' }}">
                            <a href="{{ route('blowing1statistics') }}" class="menu-link">
                                <div data-i18n="blowing">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ Route::is('filling1img', 'filling1statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="filling">Filling</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('filling1img') ? 'active' : '' }}">
                            <a href="{{ route('filling1img') }}" class="menu-link">
                                <div data-i18n="filling">Image Filling</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('filling1statistics') ? 'active' : '' }}">
                            <a href="{{ route('filling1statistics') }}" class="menu-link">
                                <div data-i18n="filling">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ Route::is('autoclave1img', 'autoclave1statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="autoclave">Autoclave</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('autoclave1img') ? 'active' : '' }}">
                            <a href="{{ route('autoclave1img') }}" class="menu-link">
                                <div data-i18n="autoclave">Image Autoclave</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('autoclave1statistics') ? 'active' : '' }}">
                            <a href="{{ route('autoclave1statistics') }}" class="menu-link">
                                <div data-i18n="autoclave">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- Visual Inspek Dropdown -->
                <li class="menu-item {{ Route::is('visualinspek1img', 'visualinspek1statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="visualinspek">Visual Inspek</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('visualinspek1img') ? 'active' : '' }}">
                            <a href="{{ route('visualinspek1img') }}" class="menu-link">
                                <div data-i18n="Analytics">Image Visual Inspek</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('visualinspek1statistics') ? 'active' : '' }}">
                            <a href="{{ route('visualinspek1statistics') }}" class="menu-link">
                                <div data-i18n="visualinspek">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ request()->routeIs('packaging1') ? 'active' : '' }}">
                    <a href="{{ route('packaging1') }}" class="menu-link">
                        <div data-i18n="Packaging">Packaging</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ Route::is('ahu1022img', 'ahu1032img', 'ahu1022statistics', 'ahu1032statistics','blowing2img', 'blowing2statistics', 'filling2img', 'filling2statistics', 'autoclaveA2img', 'autoclaveB2img', 'autoclavea2statistics', 'autoclaveb2statistics', 'visualinspek2img', 'visualinspek2statistics', 'packaging2') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-window-alt"></i>
                <div data-i18n="Authentications">Pharma 2</div>
            </a>
            <ul class="menu-sub menu-inner py-1">
                <li class="menu-item {{ request()->routeIs('ahu1022img', 'ahu1032img', 'ahu1022statistics', 'ahu1032statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="ahu">AHU</div>
                    </a>
                    <ul class="menu-sub menu-inner py-1">
                        <li class="menu-item {{ request()->routeIs('ahu1022img', 'ahua2statistics') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="ahu">AHU 102</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('ahu1022img') ? 'active' : '' }}">
                                    <a href="{{ route('ahu1022img') }}" class="menu-link">
                                        <div data-i18n="ahu">Image AHU 102</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('ahu1022statistics') ? 'active' : '' }}">
                                    <a href="{{ route('ahu1022statistics') }}" class="menu-link">
                                        <div data-i18n="ahu">Machine Statistics</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item {{ request()->routeIs('ahu1032img', 'ahu1032statistics') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="ahu">AHU 103</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('ahu1032img') ? 'active' : '' }}">
                                    <a href="{{ route('ahu1032img') }}" class="menu-link">
                                        <div data-i18n="ahu">Image AHU 103</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('ahu1032statistics') ? 'active' : '' }}">
                                    <a href="{{ route('ahu1032statistics') }}" class="menu-link">
                                        <div data-i18n="ahu" >Machine Statistics</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ Route::is('prefrom2imgmobile','blowing2imgmobile','blowing2img', 'blowing2statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="blowing">Blowing</div>
                    </a>
                    <ul class="menu-sub">
                        @php
                            $mobile = new Detection\MobileDetect();
                            if ($mobile->isMobile()) {
                        @endphp
                        <li class="menu-item {{ request()->routeIs('prefrom2imgmobile') ? 'active' : '' }}">
                            <a href="{{ route('prefrom2imgmobile') }}" class="menu-link">
                                <div data-i28n="blowing">Image Prefrom</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('blowing2imgmobile') ? 'active' : '' }}">
                            <a href="{{ route('blowing2imgmobile') }}" class="menu-link">
                                <div data-i28n="blowing">Image Blowing</div>
                            </a>
                        </li>
                        @php
                        } else {
                        @endphp
                        <li class="menu-item {{ request()->routeIs('blowing2img') ? 'active' : '' }}">
                            <a href="{{ route('blowing2img') }}" class="menu-link">
                                <div data-i28n="blowing">Image Blowing</div>
                            </a>
                        </li>
                        @php
                        }
                        @endphp
                        <li class="menu-item {{ request()->routeIs('blowing2statistics') ? 'active' : '' }}">
                            <a href="{{ route('blowing2statistics') }}" class="menu-link">
                                <div data-i28n="blowing">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ Route::is('filling2img', 'filling2statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i28n="filling">Filling</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('filling2img') ? 'active' : '' }}">
                            <a href="{{ route('filling2img') }}" class="menu-link">
                                <div data-i28n="filling">Image Filling</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('filling2statistics') ? 'active' : '' }}">
                            <a href="{{ route('filling2statistics') }}" class="menu-link">
                                <div data-i28n="filling">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ request()->routeIs('autoclaveA2img', 'autoclaveB2img', 'autoclavea2statistics', 'autoclaveb2statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="autoclave">Autoclave</div>
                    </a>
                    <ul class="menu-sub menu-inner py-1">
                        <li class="menu-item {{ request()->routeIs('autoclaveA2img', 'autoclavea2statistics') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="autoclave">Autoclave A</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('autoclaveA2img') ? 'active' : '' }}">
                                    <a href="{{ route('autoclaveA2img') }}" class="menu-link">
                                        <div data-i18n="autoclave">Image Autoclave A</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('autoclavea2statistics') ? 'active' : '' }}">
                                    <a href="{{ route('autoclavea2statistics') }}" class="menu-link">
                                        <div data-i18n="autoclave">Machine Statistics A</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item {{ request()->routeIs('autoclaveB2img', 'autoclaveb2statistics') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="autoclave">Autoclave B</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('autoclaveB2img') ? 'active' : '' }}">
                                    <a href="{{ route('autoclaveB2img') }}" class="menu-link">
                                        <div data-i18n="autoclave">Image Autoclave B</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('autoclaveb2statistics') ? 'active' : '' }}">
                                    <a href="{{ route('autoclaveb2statistics') }}" class="menu-link">
                                        <div data-i18n="autoclave" >Machine Statistics B</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="menu-item {{ Route::is('visualinspek2img', 'visualinspek2statistics') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="visualinspek">Visual Inspek</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('visualinspek2img') ? 'active' : '' }}">
                            <a href="{{ route('visualinspek2img') }}" class="menu-link">
                                <div data-i18n="visualinspek">Image Visual Inspek</div>
                            </a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('visualinspek2statistics') ? 'active' : '' }}">
                            <a href="{{ route('visualinspek2statistics') }}" class="menu-link">
                                <div data-i18n="visualinspek">Machine Statistics</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item {{ request()->routeIs('packaging2') ? 'active' : '' }}">
                    <a href="{{ route('packaging2') }}" class="menu-link">
                        <div data-i18n="Packaging">Packaging</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ Route::is('bfs', 'autoclave3', 'packaging3') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-window-alt"></i>
                <div data-i18n="Misc">Pharma 3</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('bfs') ? 'active' : '' }}">
                    <a href="{{ route('bfs') }}" class="menu-link">
                        <div data-i18n="bfs">BFS</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('autoclave3') ? 'active' : '' }}">
                    <a href="{{ route('autoclave3') }}" class="menu-link">
                        <div data-i18n="autoclave">Auto Clave</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('packaging3') ? 'active' : '' }}">
                    <a href="{{ route('packaging3') }}" class="menu-link">
                        <div data-i18n="packaging">Packaging</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Monitoring</span>
        </li>
        <li class="menu-item {{ Route::is('streaming1', 'streaming2', 'streaming3') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bxs-chip"></i>
                <div data-i18n="Au">Streaming Pharma</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('streaming1') ? 'active' : '' }}">
                    <a href="{{ route('streaming1') }}" class="menu-link">
                        <div data-i18n="flowing">Pharma 1</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('streaming2') ? 'active' : '' }}">
                    <a href="{{ route('streaming2') }}" class="menu-link">
                        <div data-i18n="filling">Pharma 2</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('streaming3') ? 'active' : '' }}">
                    <a href="{{ route('streaming3') }}" class="menu-link">
                        <div data-i18n="autoclave">Pharma 3</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Form</span>
        </li>
        <li class="menu-item {{ Route::is('BatchInputForm1', 'BatchInputForm2', 'BatchInputForm3', 'BatchInputForm4','formBlowing1', 'formFilling1', 'formAutoclaveb1', 'downtimeC1','formBlowing2', 'formFilling2', 'formAutoclaveb2', 'downtimeC2','formBlowing3', 'formFilling3', 'formAutoclaveb3', 'downtimeC3','formBlowing4', 'formFilling4', 'formAutoclaveb4', 'downtimeC4','formAutoclavea1', 'formvisualInspect1', 'formpackaging1', 'formAutoclavea2', 'formvisualInspect2', 'formpackaging2', 'formAutoclavea3', 'formvisualInspect3', 'formpackaging3', 'formAutoclavea4', 'formvisualInspect4', 'formpackaging4', 'downtimeF1', 'downtimeF2', 'downtimeF3', 'downtimeF4') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bxs-archive "></i>
                <div data-i18n="Au">Production</div>
            </a>
            <ul class="menu-sub menu-inner py-1">

                <!-- Pharma 1 -->
                <li class="menu-item {{ request()->routeIs('BatchInputForm1','formBlowing1', 'formFilling1', 'formAutoclaveb1', 'downtimeC1','formAutoclavea1', 'formvisualInspect1', 'formpackaging1', 'downtimeF1') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="flowing">Pharma 1</div>
                    </a>
                    <ul class="menu-sub menu-inner py-1">
                        <!-- Batch Input -->
                        <li class="menu-item {{ request()->routeIs('BatchInputForm1') ? 'active' : '' }}">
                            <a href="{{ route('BatchInputForm1') }}" class="menu-link">
                                <div data-i18n="batchinput">Batch Input</div>
                            </a>
                        </li>
                        <!-- Kelas C -->
                        <li class="menu-item {{ request()->routeIs('formBlowing1', 'formFilling1', 'formAutoclaveb1', 'downtimeC1') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasC">Kelas C</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formBlowing1') ? 'active' : '' }}">
                                    <a href="{{ route('formBlowing1') }}" class="menu-link">
                                        <div data-i18n="blowing">Blowing</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formFilling1') ? 'active' : '' }}">
                                    <a href="{{ route('formFilling1') }}" class="menu-link">
                                        <div data-i18n="filling">Filling</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formAutoclaveb1') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclaveb1') }}" class="menu-link">
                                        <div data-i18n="autoclave">Autoclave Before</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeC1') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeC1') }}" class="menu-link">
                                        <div data-i18n="downtimeC">Downtime C</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Kelas F -->
                        <li class="menu-item {{ request()->routeIs('formAutoclavea1', 'formvisualInspect1', 'formpackaging1', 'downtimeF1') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasF">Kelas F</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formAutoclavea1') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclavea1') }}" class="menu-link">
                                        <div data-i18n="autoclaveAfter">Autoclave After</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formvisualInspect1') ? 'active' : '' }}">
                                    <a href="{{ route('formvisualInspect1') }}" class="menu-link">
                                        <div data-i18n="visualInspect">Visual Inspect</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formpackaging1') ? 'active' : '' }}">
                                    <a href="{{ route('formpackaging1') }}" class="menu-link">
                                        <div data-i18n="packaging">Packaging</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeF1') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeF1') }}" class="menu-link">
                                        <div data-i18n="downtimeF">Downtime F</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <!-- Pharma 2 -->
                <li class="menu-item {{ request()->routeIs('BatchInputForm2','formBlowing2', 'formFilling2', 'formAutoclaveb2', 'downtimeC2', 'formAutoclavea2', 'formvisualInspect2', 'formpackaging2', 'downtimeF2') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div data-i18n="flowing">Pharma 2</div>
                    </a>
                    <ul class="menu-sub menu-inner py-1">
                        <!-- Batch Input -->
                        <li class="menu-item {{ request()->routeIs('BatchInputForm2') ? 'active' : '' }}">
                            <a href="{{ route('BatchInputForm2') }}" class="menu-link">
                                <div data-i18n="batchinput">Batch Input</div>
                            </a>
                        </li>
                        <!-- Kelas C -->
                        <li class="menu-item {{ request()->routeIs('formBlowing2', 'formFilling2', 'formAutoclaveb2', 'downtimeC2') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasC">Kelas C</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formBlowing2') ? 'active' : '' }}">
                                    <a href="{{ route('formBlowing2') }}" class="menu-link">
                                        <div data-i18n="blowing">Blowing</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formFilling2') ? 'active' : '' }}">
                                    <a href="{{ route('formFilling2') }}" class="menu-link">
                                        <div data-i18n="filling">Filling</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formAutoclaveb2') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclaveb2') }}" class="menu-link">
                                        <div data-i18n="autoclave">Autoclave Before</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeC2') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeC2') }}" class="menu-link">
                                        <div data-i18n="downtimeC">Downtime C</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Kelas F -->
                        <li class="menu-item {{ request()->routeIs('formAutoclavea2', 'formvisualInspect2', 'formpackaging2', 'downtimeF2') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasF">Kelas F</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formAutoclavea2') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclavea2') }}" class="menu-link">
                                        <div data-i18n="autoclaveAfter">Autoclave After</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formvisualInspect2') ? 'active' : '' }}">
                                    <a href="{{ route('formvisualInspect2') }}" class="menu-link">
                                        <div data-i18n="visualInspect">Visual Inspect</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formpackaging2') ? 'active' : '' }}">
                                    <a href="{{ route('formpackaging2') }}" class="menu-link">
                                        <div data-i18n="packaging">Packaging</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeF2') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeF2') }}" class="menu-link">
                                        <div data-i18n="downtimeF">Downtime F</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <!-- Pharma 3 -->
                <li class="menu-item {{ request()->routeIs('BatchInputForm3','formBlowing3', 'formFilling3', 'formAutoclaveb3', 'downtimeC3', 'formAutoclavea3', 'formvisualInspect3', 'formpackaging3', 'downtimeF3') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" disabled class="menu-link menu-toggle">
                        <div data-i18n="flowing">Pharma 3 (Coming soon)</div>
                    </a>
                    <ul class="menu-sub menu-inner py-1">
                        <!-- Batch Input -->
                        <li class="menu-item {{ request()->routeIs('BatchInputForm3') ? 'active' : '' }}">
                            <a href="{{ route('BatchInputForm3') }}" class="menu-link">
                                <div data-i18n="batchinput">Batch Input</div>
                            </a>
                        </li>
                        <!-- Kelas C -->
                        <li class="menu-item {{ request()->routeIs('formBlowing3', 'formFilling3', 'formAutoclaveb3', 'downtimeC3') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasC">Kelas C</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formBlowing3') ? 'active' : '' }}">
                                    <a href="{{ route('formBlowing3') }}" class="menu-link">
                                        <div data-i18n="blowing">Blowing</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formFilling3') ? 'active' : '' }}">
                                    <a href="{{ route('formFilling3') }}" class="menu-link">
                                        <div data-i18n="filling">Filling</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formAutoclaveb3') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclaveb3') }}" class="menu-link">
                                        <div data-i18n="autoclave">Autoclave Before</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeC3') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeC3') }}" class="menu-link">
                                        <div data-i18n="downtimeC">Downtime C</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Kelas F -->
                        <li class="menu-item {{ request()->routeIs('formAutoclavea3', 'formvisualInspect3', 'formpackaging3', 'downtimeF3') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasF">Kelas F</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formAutoclavea3') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclavea3') }}" class="menu-link">
                                        <div data-i18n="autoclaveAfter">Autoclave After</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formvisualInspect3') ? 'active' : '' }}">
                                    <a href="{{ route('formvisualInspect3') }}" class="menu-link">
                                        <div data-i18n="visualInspect">Visual Inspect</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formpackaging3') ? 'active' : '' }}">
                                    <a href="{{ route('formpackaging3') }}" class="menu-link">
                                        <div data-i18n="packaging">Packaging</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeF3') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeF3') }}" class="menu-link">
                                        <div data-i18n="downtimeF">Downtime F</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <!-- Pharma 4 -->
                <li class="menu-item {{ request()->routeIs('BatchInputForm4','formBlowing4', 'formFilling4', 'formAutoclaveb4', 'downtimeC4', 'formAutoclavea4', 'formvisualInspect4', 'formpackaging4', 'downtimeF4') ? 'active open' : '' }}">
                    <a href="javascript:void(0);" disabled class="menu-link menu-toggle">
                        <div data-i18n="flowing">Pharma 4 (Coming Soon)</div>
                    </a>
                    <ul class="menu-sub menu-inner py-1">
                        <!-- Batch Input -->
                        <li class="menu-item {{ request()->routeIs('BatchInputForm4') ? 'active' : '' }}">
                            <a href="{{ route('BatchInputForm4') }}" class="menu-link">
                                <div data-i18n="batchinput">Batch Input</div>
                            </a>
                        </li>
                        <!-- Kelas C -->
                        <li class="menu-item {{ request()->routeIs('formBlowing4', 'formFilling4', 'formAutoclaveb4', 'downtimeC4') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasC">Kelas C</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formBlowing4') ? 'active' : '' }}">
                                    <a href="{{ route('formBlowing4') }}" class="menu-link">
                                        <div data-i18n="blowing">Blowing</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formFilling4') ? 'active' : '' }}">
                                    <a href="{{ route('formFilling4') }}" class="menu-link">
                                        <div data-i18n="filling">Filling</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formAutoclaveb4') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclaveb4') }}" class="menu-link">
                                        <div data-i18n="autoclave">Autoclave Before</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeC4') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeC4') }}" class="menu-link">
                                        <div data-i18n="downtimeC">Downtime C</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Kelas F -->
                        <li class="menu-item {{ request()->routeIs('formAutoclavea4', 'formvisualInspect4', 'formpackaging4', 'downtimeF4') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <div data-i18n="kelasF">Kelas F</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item {{ request()->routeIs('formAutoclavea4') ? 'active' : '' }}">
                                    <a href="{{ route('formAutoclavea4') }}" class="menu-link">
                                        <div data-i18n="autoclaveAfter">Autoclave After</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formvisualInspect4') ? 'active' : '' }}">
                                    <a href="{{ route('formvisualInspect4') }}" class="menu-link">
                                        <div data-i18n="visualInspect">Visual Inspect</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('formpackaging4') ? 'active' : '' }}">
                                    <a href="{{ route('formpackaging4') }}" class="menu-link">
                                        <div data-i18n="packaging">Packaging</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('downtimeF4') ? 'active' : '' }}">
                                    <a href="{{ route('downtimeF4') }}" class="menu-link">
                                        <div data-i18n="downtimeF">Downtime F</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

            </ul>
        </li>
        @if (Auth::getUser()->type == 1)
        <li class="menu-item {{ Route::is('machine-manager') ? 'active' : '' }}">
            <a href="{{ route('machine-manager') }}" class="menu-link" onclick="closeNavbar()">
                <i class="menu-icon bx bxs-car-mechanic bx-flip-vertical"></i>
                <div data-i18n="Analytics">Machine Manager</div>
            </a>
        </li>
        @endif


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Basic</span>
        </li>
        @if (Auth::getUser()->type == 1)
        <li class="menu-item {{ Route::is('user') ? 'active' : '' }}">
            <a href="{{ route('user') }}" class="menu-link" onclick="closeNavbar()">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Analytics">User Management</div>
            </a>
        </li>
        @endif
        <li class="menu-item {{ Route::is('data-manajer') ? 'active' : '' }}">
            <a href="{{ route('data-manajer') }}" class="menu-link" onclick="closeNavbar()">
                <i class="menu-icon bx bx-file bx-flip-vertical"></i>
                <div data-i18n="Analytics">File Manager</div>
            </a>
        </li>
        @if (Auth::getUser()->type == 1)
        <li class="menu-item {{ Route::is('device-manager') ? 'active' : '' }}">
            <a href="{{ route('device-manager') }}" class="menu-link" onclick="closeNavbar()">
                <i class="menu-icon bx bx-devices  bx-flip-vertical"></i>
                <div data-i18n="Analytics">Device Manager</div>
            </a>
        </li>
        @endif
    </ul>
</aside>
<!-- / Sidebar -->
