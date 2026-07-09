@extends('layouts.app')

@section('container')
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Production /</span> Pharma
                {{ strtoupper($config['line']) }}</h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- Account -->
                        <hr class="my-0" />
                        <div class="card-body">
                            <!-- Text alignment -->
                            <div class="d-flex justify-content-between">
                                <h3 class="mb-3 text-primary">Visual Inspect {{ strtoupper($config['line']) }}</h3>
                                <small class="text-muted float-end">Satoria Aneka</small>
                            </div>
                            <!-- Text alignment -->
                            <div id="alertPlaceholder"></div> <!-- Placeholder untuk alert -->

                            <form id="formAccountSettings" method="POST" action="{{ route('formVispekPost') }}"
                                onsubmit="return validateForm()">
                                @csrf
                                <input type="hidden" value="{{ $config['line'] }}" name="line">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input class="form-control @error('tanggal') is-invalid @enderror" type="date"
                                            id="tanggal" name="tanggal" required autofocus />
                                        @error('tanggal')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="nobatch" class="form-label">No Batch</label>
                                        <select class="form-select @error('nobatch') is-invalid @enderror" id="nobatch"
                                            name="nobatch" required aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih No Batch </option>
                                            @foreach ($config['batchList'] as $bl)
                                                <option value="{{ $bl->id }}">{{ $bl->batch }}</option>
                                            @endforeach
                                        </select>
                                        @error('nobatch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="grup" class="form-label">Grup</label>
                                        <select class="form-select @error('grup') is-invalid @enderror" id="grup"
                                            name="grup" required aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih Grup </option>
                                            <option value="0">A</option>
                                            <option value="1">B</option>
                                            <option value="2">C</option>
                                            <option value="3">D</option>
                                        </select>
                                        @error('grup')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="shift" class="form-label">Shift</label>
                                        <select class="form-select @error('shift') is-invalid @enderror" id="shift"
                                            name="shift" required aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih Shift </option>
                                            <option value="0">1</option>
                                            <option value="1">2</option>
                                            <option value="2">3</option>
                                        </select>
                                        @error('shift')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="start" class="form-label">Start (HH.mm)</label>
                                        <div class="input-group">
                                            <input type="time" class="form-control @error('start') is-invalid @enderror"
                                                id="start" name="start" required aria-describedby="button-addon1" />
                                            <button class="btn btn-outline-primary" type="button"
                                                id="generateStart">Generate</button>
                                        </div>
                                        @error('start')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="end" class="form-label">End (HH.mm)</label>
                                        <div class="input-group">
                                            <input type="time" class="form-control @error('end') is-invalid @enderror"
                                                id="end" name="end" required aria-describedby="button-addon2" />
                                            <button class="btn btn-outline-primary" type="button"
                                                id="generateEnd">Generate</button>
                                        </div>
                                        @error('end')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="durasitotal" class="form-label">Durasi Total (HH.mm)</label>
                                        <input class="form-control @error('durasitotal') is-invalid @enderror"
                                            type="time" id="durasitotal" name="durasitotal" readonly />
                                        @error('durasitotal')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="inputbotol" class="form-label">Input Botol</label>
                                        <input class="form-control @error('inputbotol') is-invalid @enderror" type="number"
                                            id="inputbotol" name="inputbotol" readonly />
                                        @error('inputbotol')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="partikelmelayang" class="form-label">Partikel Melayang</label>
                                        <input class="form-control @error('partikelmelayang') is-invalid @enderror"
                                            type="number" id="partikelmelayang" name="partikelmelayang"
                                            placeholder="Enter Partikel Melayang (Opsional)" />
                                        @error('partikelmelayang')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="partikelmenempel" class="form-label">Partikel Menempel</label>
                                        <input class="form-control @error('partikelmenempel') is-invalid @enderror"
                                            type="number" id="partikelmenempel" name="partikelmenempel"
                                            placeholder="Enter Partikel Menempel (Opsional)" />
                                        @error('partikelmenempel')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="partikellelehan" class="form-label">Partikel Lelehan</label>
                                        <input class="form-control @error('partikellelehan') is-invalid @enderror"
                                            type="number" id="partikellelehan" name="partikellelehan"
                                            placeholder="Enter Partikel Lelehan (Opsional)" />
                                        @error('partikellelehan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="penyok" class="form-label">Penyok</label>
                                        <input class="form-control @error('penyok') is-invalid @enderror" type="number"
                                            id="penyok" name="penyok" placeholder="Enter Penyok (Opsional)" />
                                        @error('penyok')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="miring" class="form-label">Miring</label>
                                        <input class="form-control @error('miring') is-invalid @enderror" type="number"
                                            id="miring" name="miring" placeholder="Enter Miring (Opsional)" />
                                        @error('miring')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="kotmir" class="form-label">Kotmir</label>
                                        <input class="form-control @error('kotmir') is-invalid @enderror" type="number"
                                            id="kotmir" name="kotmir" placeholder="Enter Kotmir (Opsional)" />
                                        @error('kotmir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botolkuning" class="form-label">Botol Kuning</label>
                                        <input class="form-control @error('botolkuning') is-invalid @enderror"
                                            type="number" id="botolkuning" name="botolkuning"
                                            placeholder="Enter Botol Kuning (Opsional)" />
                                        @error('botolkuning')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botolcebol" class="form-label">Botol Cebol</label>
                                        <input class="form-control @error('botolcebol') is-invalid @enderror"
                                            type="number" id="botolcebol" name="botolcebol"
                                            placeholder="Enter Botol Cebol (Opsional)" />
                                        @error('botolcebol')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botoltipis" class="form-label">Botol Tipis</label>
                                        <input class="form-control @error('botoltipis') is-invalid @enderror"
                                            type="number" id="botoltipis" name="botoltipis"
                                            placeholder="Enter Botol Tipis (Opsional)" />
                                        @error('botoltipis')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botolbulat" class="form-label">Botol Bulat</label>
                                        <input class="form-control @error('botolbulat') is-invalid @enderror"
                                            type="number" id="botolbulat" name="botolbulat"
                                            placeholder="Enter Botol Bulat (Opsional)" />
                                        @error('botolbulat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botolgembungsebelah" class="form-label">Botol Gembung Sebelah</label>
                                        <input class="form-control @error('botolgembungsebelah') is-invalid @enderror"
                                            type="number" id="botolgembungsebelah" name="botolgembungsebelah"
                                            placeholder="Enter Botol Gembung Sebelah (Opsional)" />
                                        @error('botolgembungsebelah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botolgendut" class="form-label">Botol Gendut</label>
                                        <input class="form-control @error('botolgendut') is-invalid @enderror"
                                            type="number" id="botolgendut" name="botolgendut"
                                            placeholder="Enter Botol Gendut (Opsional)" />
                                        @error('botolgendut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botolkotak" class="form-label">Botol kotak</label>
                                        <input class="form-control @error('botolkotak') is-invalid @enderror"
                                            type="number" id="botolkotak" name="botolkotak"
                                            placeholder="Enter Botol Kotak (Opsional)" />
                                        @error('botolkotak')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="leherpenyok" class="form-label">Leher Penyok</label>
                                        <input class="form-control @error('leherpenyok') is-invalid @enderror"
                                            type="number" id="leherpenyok" name="leherpenyok"
                                            placeholder="Enter Leher Penyok (Opsional)" />
                                        @error('leherpenyok')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="botollebar" class="form-label">Botol Lebar</label>
                                        <input class="form-control @error('botollebar') is-invalid @enderror"
                                            type="number" id="botollebar" name="botollebar"
                                            placeholder="Enter Botol Lebar (Opsional)" />
                                        @error('botollebar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="TBB" class="form-label">TBB</label>
                                        <input class="form-control @error('TBB') is-invalid @enderror" type="number"
                                            id="TBB" name="TBB" placeholder="Enter TBB (Opsional)" />
                                        @error('TBB')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="penyokpundak" class="form-label">Penyok Pundak</label>
                                        <input class="form-control @error('penyokpundak') is-invalid @enderror"
                                            type="number" id="penyokpundak" name="penyokpundak"
                                            placeholder="Enter Penyok Pundak (Opsional)" />
                                        @error('penyokpundak')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="goresan" class="form-label">Goresan</label>
                                        <input class="form-control @error('goresan') is-invalid @enderror" type="number"
                                            id="goresan" name="goresan" placeholder="Enter Goresan (Opsional)" />
                                        @error('goresan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="goresdlm" class="form-label">Gores Dalam</label>
                                        <input class="form-control @error('goresdlm') is-invalid @enderror"
                                            type="number" id="goresdlm" name="goresdlm"
                                            placeholder="Enter Gores Dalam (Opsional)" />
                                        @error('goresdlm')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="mataikanbtl" class="form-label">Mata Ikan (botol)</label>
                                        <input class="form-control @error('mataikanbtl') is-invalid @enderror"
                                            type="number" id="mataikanbtl" name="mataikanbtl"
                                            placeholder="Enter Mata Ikan (botol) (Opsional)" />
                                        @error('mataikanbtl')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="mataikancapset" class="form-label">mata ikan (capset)</label>
                                        <input class="form-control @error('mataikancapset') is-invalid @enderror"
                                            type="number" id="mataikancapset" name="mataikancapset"
                                            placeholder="Enter mata ikan (capset) (Opsional)" />
                                        @error('finning')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="bottom" class="form-label">Bottom</label>
                                        <input class="form-control @error('bottom') is-invalid @enderror" type="number"
                                            id="bottom" name="bottom" placeholder="Enter Bottom (Opsional)" />
                                        @error('bottom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="capsobek" class="form-label">Cap Sobek</label>
                                        <input class="form-control @error('capsobek') is-invalid @enderror"
                                            type="number" id="capsobek" name="capsobek"
                                            placeholder="Enter Cap Sobek (Opsional)" />
                                        @error('capsobek')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="capkuning" class="form-label">Cap kuning</label>
                                        <input class="form-control @error('capkuning') is-invalid @enderror"
                                            type="number" id="capkuning" name="capkuning"
                                            placeholder="Enter Cap kuning (Opsional)" />
                                        @error('capkuning')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="capmiring" class="form-label">Cap Miring</label>
                                        <input class="form-control @error('capmiring') is-invalid @enderror"
                                            type="number" id="capmiring" name="capmiring"
                                            placeholder="Enter Cap Miring (Opsional)" />
                                        @error('capmiring')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="caplepas" class="form-label">Cap lepas</label>
                                        <input class="form-control @error('caplepas') is-invalid @enderror"
                                            type="number" id="caplepas" name="caplepas"
                                            placeholder="Enter Cap lepas (Opsional)" />
                                        @error('caplepas')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="capembun" class="form-label">Cap Embun</label>
                                        <input class="form-control @error('capembun') is-invalid @enderror"
                                            type="number" id="capembun" name="capembun"
                                            placeholder="Enter Cap Embun (Opsional)" />
                                        @error('capembun')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="hangerpatahlelehan" class="form-label">Hanger Patah Lelehan</label>
                                        <input class="form-control @error('hangerpatahlelehan') is-invalid @enderror"
                                            type="number" id="hangerpatahlelehan" name="hangerpatahlelehan"
                                            placeholder="Enter Hanger Patah Lelehan (Opsional)" />
                                        @error('hangerpatahlelehan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="hangerpatahringluar" class="form-label">Hanger Patah Ring Luar</label>
                                        <input class="form-control @error('hangerpatahringluar') is-invalid @enderror"
                                            type="number" id="hangerpatahringluar" name="hangerpatahringluar"
                                            placeholder="Enter Hanger Parah Ring Luar (Opsional)" />
                                        @error('hangerpatahringluar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="hangerpatahringdalam" class="form-label">Hanger Patah Ring Dalam</label>
                                        <input class="form-control @error('hangerpatahringdalam') is-invalid @enderror"
                                            type="number" id="hangerpatahringdalam" name="hangerpatahringdalam"
                                            placeholder="Enter Hanger Parah Ring Dalam (Opsional)" />
                                        @error('hangerpatahringdalam')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="hkuning" class="form-label">H. Kuning</label>
                                        <input class="form-control @error('hkuning') is-invalid @enderror" type="number"
                                            id="hkuning" name="hkuning" placeholder="Enter H. Kuning (Opsional)" />
                                        @error('hkuning')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="tanpahanger" class="form-label">Tanpa Hanger</label>
                                        <input class="form-control @error('tanpahanger') is-invalid @enderror"
                                            type="number" id="tanpahanger" name="tanpahanger"
                                            placeholder="Enter Tanpa Hanger (Opsional)" />
                                        @error('tanpahanger')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="hangerhitam" class="form-label">Hanger Hitam</label>
                                        <input class="form-control @error('hangerhitam') is-invalid @enderror"
                                            type="number" id="hangerhitam" name="hangerhitam"
                                            placeholder="Enter Hanger Hitam (Opsional)" />
                                        @error('hangerhitam')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="hpatahlidah" class="form-label">Hanger Patah Lidah</label>
                                        <input class="form-control @error('hpatahlidah') is-invalid @enderror"
                                            type="number" id="hpatahlidah" name="hpatahlidah"
                                            placeholder="Enter Hanger Patah Lidah (Opsional)" />
                                        @error('hpatahlidah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="volumelebih" class="form-label">Volume Lebih</label>
                                        <input class="form-control @error('volumelebih') is-invalid @enderror"
                                            type="number" id="volumelebih" name="volumelebih"
                                            placeholder="Enter Volume Lebih (Opsional)" />
                                        @error('volumelebih')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="volumekurang" class="form-label">Volume Kurang</label>
                                        <input class="form-control @error('volumekurang') is-invalid @enderror"
                                            type="number" id="volumekurang" name="volumekurang"
                                            placeholder="Enter Volume Kurang (Opsional)" />
                                        @error('volumekurang')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="buram" class="form-label">Buram</label>
                                        <input class="form-control @error('buram') is-invalid @enderror" type="number"
                                            id="buram" name="buram" placeholder="Enter buram (Opsional)" />
                                        @error('buram')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="relent" class="form-label">Relent</label>
                                        <input class="form-control @error('relent') is-invalid @enderror" type="number"
                                            id="relent" name="relent" placeholder="Enter Relent (Opsional)" />
                                        @error('relent')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="skalatidakterbaca" class="form-label">Skala Tidak Terbaca</label>
                                        <input class="form-control @error('skalatidakterbaca') is-invalid @enderror"
                                            type="number" id="skalatidakterbaca" name="skalatidakterbaca"
                                            placeholder="Enter Skala Tidak Terbaca (Opsional)" />
                                        @error('skalatidakterbaca')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="sealer" class="form-label">Sealer</label>
                                        <input class="form-control @error('sealer') is-invalid @enderror" type="number"
                                            id="sealer" name="sealer" placeholder="Enter Sealer (Opsional)" />
                                        @error('sealer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="pinbottommiring" class="form-label">Pin Bottom Miring</label>
                                        <input class="form-control @error('pinbottommiring') is-invalid @enderror"
                                            type="number" id="pinbottommiring" name="pinbottommiring"
                                            placeholder="Enter Pin Bottom Miring (Opsional)" />
                                        @error('pinbottommiring')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="bocor" class="form-label">Bocor</label>
                                        <input class="form-control @error('bocor') is-invalid @enderror" type="number"
                                            id="bocor" name="bocor" placeholder="Enter Bocor (Opsional)" />
                                        @error('bocor')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="capfiber" class="form-label">Cap Fiber</label>
                                        <input class="form-control @error('capfiber') is-invalid @enderror" type="number"
                                            id="capfiber" name="capfiber" placeholder="Enter Cap Fiber (Opsional)" />
                                        @error('capfiber')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="blackspotcap" class="form-label">BlackSpot Cap</label>
                                        <input class="form-control @error('blackspotcap') is-invalid @enderror" type="number"
                                            id="blackspotcap" name="blackspotcap" placeholder="Enter blackspotcap (Opsional)" />
                                        @error('blackspotcap')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="sampleipc" class="form-label">sampel ipc</label>
                                        <input class="form-control @error('sampleipc') is-invalid @enderror" type="number"
                                            id="sampleipc" name="sampleipc" placeholder="Enter Sampel IPC (Wajib)" required/>
                                        @error('sampleipc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="outputinchamber" class="form-label">Output Masuk Packaging</label>
                                        <input class="form-control @error('outputinchamber') is-invalid @enderror"
                                            type="number" id="outputinchamber" name="outputinchamber" readonly />
                                        @error('outputinchamber')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="startlineclearance" class="form-label">Start Line Clearance
                                            (HH.mm)</label>
                                        <input class="form-control @error('startlineclearance') is-invalid @enderror"
                                            type="time" id="startlineclearance" name="startlineclearance" required />
                                        @error('startlineclearance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="endlineclearance" class="form-label">End Line Clearance
                                            (HH.mm)</label>
                                        <input class="form-control @error('endlineclearance') is-invalid @enderror"
                                            type="time" id="endlineclearance" name="endlineclearance" required />
                                        @error('endlineclearance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="totallineclearance" class="form-label">Total Line Clearance
                                            (HH.mm)</label>
                                        <input class="form-control @error('totallineclearance') is-invalid @enderror"
                                            type="time" id="totallineclearance" name="totallineclearance" readonly />
                                        @error('totallineclearance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="sampelqc" class="form-label">Sampel QC</label>
                                        <input class="form-control @error('sampelqc') is-invalid @enderror" type="number"
                                            id="sampelqc" name="sampelqc" placeholder="Enter Sampel QC (Opsional)" />
                                        @error('sampelqc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="komentar" class="form-label">Note</label>
                                        <textarea class="form-control @error('komentar') is-invalid @enderror" id="komentar" name="komentar"
                                            placeholder="Enter Note (Opsional)"></textarea>
                                        @error('komentar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2" id="batchInput">Save
                                            Changes</button>
                                        <div class="btn btn-primary ps-4 pe-4" id="batchLoading" readonly hidden><i
                                                class='bx bx-loader-alt bx-spin'></i></div>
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
                                <div id="successToast" class="toast align-items-center bg-success border-0"
                                    role="alert" aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body">
                                            @if (session()->has('success'))
                                                {{ session('success') }}
                                            @endif
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                            data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </div>
                                <!-- Error Toast -->
                                <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body">
                                            @if (session()->has('errors'))
                                                {{ session('errors')->first() }}
                                            @endif
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                            data-bs-dismiss="toast" aria-label="Close"></button>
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
        var batchList = @json($config['batchList']);
        var fillingList = @json($config['autoclaveaList']);
        var batch = $('#nobatch');

        function validateForm() {
            let isValid = true;
            const form = $('#formAccountSettings');
            const inputs = form.find('input, select, textarea');

            inputs.each(function() {
                if ($(this).attr('required') && !$(this).val()) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            var batchVal = batch.val();
            var selectedBatch = batchList.find(b => b.id == batchVal);

            if (selectedBatch && (selectedBatch.autoclavea === 0)) {
                alert('Batch ' + selectedBatch.batch + ' from form autoclave after has not been submitted yet.');
                isValid = false;
            }

            if (isValid) {
                $('#batchInput').attr('hidden', true);
                $('#batchLoading').removeAttr('hidden');
                form.submit(); // Submit form secara manual jika validasi berhasil
            }

            return false; // Pastikan form tidak disubmit secara default
        }

        $(document).ready(function() {
            batch.on('change', function() {
                var batchVal = batch.val();
                var filling = fillingList.find(f => f.batch == batchVal);
                // console.log(filling.hasilbaik)
                if (filling) {
                    $('#inputbotol').val(filling.outputmasukvispek);
                } else {
                    $('#inputbotol').val('');
                }
            });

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

            function calculateOutputMasukChamber() {
                // Get values from input fields
                const inputBotol = parseInt($('#inputbotol').val()) || 0;
                const partikelMelayang = parseInt($('#partikelmelayang').val()) || 0;
                const partikelMenempel = parseInt($('#partikelmenempel').val()) || 0;
                const partikelLelehan = parseInt($('#partikellelehan').val()) || 0;
                const penyok = parseInt($('#penyok').val()) || 0;
                const miring = parseInt($('#miring').val()) || 0;
                const kotmir = parseInt($('#kotmir').val()) || 0;
                const botolKuning = parseInt($('#botolkuning').val()) || 0;
                const botolCebol = parseInt($('#botolcebol').val()) || 0;
                const botolTipis = parseInt($('#botoltipis').val()) || 0;
                const botolBulat = parseInt($('#botolbulat').val()) || 0;
                const botolGembungSebelah = parseInt($('#botolgembungsebelah').val()) || 0;
                const botolGendut = parseInt($('#botolgendut').val()) || 0;
                const botolKotak = parseInt($('#botolkotak').val()) || 0;
                const leherPenyok = parseInt($('#leherpenyok').val()) || 0;
                const botolLebar = parseInt($('#botollebar').val()) || 0;
                const TBB = parseInt($('#TBB').val()) || 0;
                const penyokPundak = parseInt($('#penyokpundak').val()) || 0;
                const goresan = parseInt($('#goresan').val()) || 0;
                const goresDalam = parseInt($('#goresdlm').val()) || 0;
                const mataIkanBtl = parseInt($('#mataikanbtl').val()) || 0;
                const mataIkanCapset = parseInt($('#mataikancapset').val()) || 0;
                const bottom = parseInt($('#bottom').val()) || 0;
                const capSobek = parseInt($('#capsobek').val()) || 0;
                const capKuning = parseInt($('#capkuning').val()) || 0;
                const capMiring = parseInt($('#capmiring').val()) || 0;
                const capLepas = parseInt($('#caplepas').val()) || 0;
                const capEmbun = parseInt($('#capembun').val()) || 0;
                const hangerPatahLelehan = parseInt($('#hangerpatahlelehan').val()) || 0;
                const hangerPatahRingLuar = parseInt($('#hangerpatahringluar').val()) || 0;
                const hangerPatahRingDalam = parseInt($('#hangerpatahringdalam').val()) || 0;
                const hKuning = parseInt($('#hkuning').val()) || 0;
                const tanpaHanger = parseInt($('#tanpahanger').val()) || 0;
                const hangerHitam = parseInt($('#hangerhitam').val()) || 0;
                const hangerPatahLidah = parseInt($('#hpatahlidah').val()) || 0;
                const volumeLebih = parseInt($('#volumelebih').val()) || 0;
                const volumeKurang = parseInt($('#volumekurang').val()) || 0;
                const buram = parseInt($('#buram').val()) || 0;
                const relent = parseInt($('#relent').val()) || 0;
                const skalaTidakTerbaca = parseInt($('#skalatidakterbaca').val()) || 0;
                const sealer = parseInt($('#sealer').val()) || 0;
                const pinBottomMiring = parseInt($('#pinbottommiring').val()) || 0;
                const bocor = parseInt($('#bocor').val()) || 0;
                const capFiber = parseInt($('#capfiber').val()) || 0;
                const blackspotCap = parseInt($('#blackspotcap').val()) || 0;
                const sampleipc = parseInt($('#sampleipc').val()) || 0;
                const sampelQc = parseInt($('#sampelqc').val()) || 0;



                // Calculate "Output Masuk Chamber"
                const outputMasukChamber = inputBotol - partikelMelayang - partikelMenempel - partikelLelehan -
                    penyok - miring - kotmir - botolKuning - botolCebol - botolTipis - botolBulat -
                    botolGembungSebelah - botolGendut - botolKotak - leherPenyok - botolLebar - TBB - penyokPundak -
                    goresan - goresDalam - mataIkanBtl - mataIkanCapset - bottom - capSobek - capKuning -
                    capMiring - capLepas - capEmbun - hangerPatahLelehan - hangerPatahRingLuar - hangerPatahRingDalam - hKuning - tanpaHanger -
                    hangerHitam - hangerPatahLidah - volumeLebih - volumeKurang - buram - relent -
                    skalaTidakTerbaca - sealer - pinBottomMiring - bocor - capFiber - blackspotCap - sampleipc - sampelQc;

                // Update output masuk chamber input field
                $('#outputinchamber').val(outputMasukChamber);
            }

            // Function to calculate "Total Waktu"
            function calculateTotalWaktu() {
                const startTime = $('#startlineclearance').val();
                const endTime = $('#endlineclearance').val();

                if (startTime && endTime) {
                    const start = new Date(`2000-01-01T${startTime}`);
                    const end = new Date(`2000-01-01T${endTime}`);

                    // Handle case where end time is before start time
                    if (end < start) {
                        end.setDate(end.getDate() + 1);
                    }

                    // Calculate duration in milliseconds
                    const durationMs = end - start;

                    // Convert duration to hours and minutes
                    const durationHours = Math.floor(durationMs / (1000 * 60 * 60));
                    const durationMinutes = Math.floor((durationMs % (1000 * 60 * 60)) / (1000 * 60));

                    // Format duration
                    const totallineclearance =
                        `${String(durationHours).padStart(2, '0')}:${String(durationMinutes).padStart(2, '0')}`;

                    // Update total waktu input field
                    $('#totallineclearance').val(totallineclearance);
                }
            }

            // Call calculateOutputMasukChamber initially and whenever any of the relevant input values change
            $('#inputbotol, #partikelmelayang, #partikelmenempel, #partikellelehan, #penyok, #miring, #kotmir, #botolkuning, #botolcebol, #botoltipis, #botolbulat, #botolgembungsebelah, #botolgendut, #botolkotak, #leherpenyok, #botollebar, #TBB, #penyokpundak, #goresan, #goresdlm, #mataikanbtl, #mataikancapset, #bottom, #capsobek, #capkuning, #capmiring, #caplepas, #capembun, #hangerpatahlelehan, #hangerpatahringluar, #hangerpatahringdalam, #hkuning, #tanpahanger, #hangerhitam, #hpatahlidah, #volumelebih, #volumekurang, #buram, #relent, #skalatidakterbaca, #sealer, #pinbottommiring, #bocor, #capfiber, #blackspotcap, #sampleipc, #sampelqc').on('input', calculateOutputMasukChamber);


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

            // Add event listeners to recalculate duration when start or end times change
            $('#startlineclearance, #endlineclearance').on('change', calculateTotalWaktu);
            $('#start').on('change', calculateDuration);
            $('#end').on('change', calculateDuration);
        });
    </script>
@endsection
