@extends('layouts.main')

@section('content')
<div style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('assets/images/bg3.jpeg') }}'); background-size: cover; background-position: center; height: 350px; width: 100%;"></div>

<div class="container container-content pb-5">
    <div class="main-title-box shadow-sm text-center bg-white p-5 rounded-4 mb-4">
        <h2 class="fw-bold text-navy">STRUKTUR ORGANISASI KADIN KABUPATEN BENGKALIS</h2>     
        <div class="yellow-divider"></div>
    </div>

    <div class="d-flex justify-content-center mb-4">
        <ul class="nav nav-pills main-tabs-wrapper p-1 shadow-sm bg-light rounded-3" id="main-tab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active fw-bold px-4 py-3" id="tab-pengurus" data-bs-toggle="pill" data-bs-target="#content-pengurus" type="button">DEWAN PENGURUS</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold px-4 py-3" id="tab-penasehat" data-bs-toggle="pill" data-bs-target="#content-penasehat" type="button">DEWAN PENASEHAT</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold px-4 py-3" id="tab-pertimbangan" data-bs-toggle="pill" data-bs-target="#content-pertimbangan" type="button">DEWAN PERTIMBANGAN</button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="main-tabContent">
        
        {{-- DEWAN PENGURUS --}}
        <div class="tab-pane fade show active" id="content-pengurus" role="tabpanel">
            <div class="d-flex justify-content-center flex-wrap gap-2 mb-4 nav nav-pills" role="tablist">
                <button class="btn btn-sub-tab active" data-bs-toggle="pill" data-bs-target="#sub-ketua" type="button">Ketua Umum</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#sub-wku-koor" type="button">Wakil Ketua Umum Koordinator</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#sub-wku" type="button">Wakil Ketua Umum</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#sub-komite" type="button">Ketua Komite Tetap</button>
            </div>

            <div class="tab-content border-container shadow-sm p-4 p-md-5 bg-white rounded-5">
                {{-- Ketua Umum --}}
                <div class="tab-pane fade show active text-center" id="sub-ketua">
                    <h5 class="text-navy fw-bold border-bottom border-warning d-inline-block pb-2 mb-4">Ketua Umum Kadin Kabupaten Bengkalis</h5>
                    <div class="card-ketua p-4 mx-auto shadow-sm border rounded-4" style="max-width: 350px;">
                        <div class="photo-placeholder mx-auto mb-3 bg-light rounded-3 d-flex align-items-center justify-content-center border" style="height: 250px;">
                            <span class="text-muted">[ FOTO KETUA ]</span>
                        </div>
                        <h5 class="fw-bold text-navy mb-1">NAMA KETUA</h5>
                        <p class="text-muted small mb-0">jabatan Ketua Umum</p>
                    </div>
                </div>

                {{-- WKU Koordinator --}}
                <div class="tab-pane fade" id="sub-wku-koor">
                    <div class="row g-4 justify-content-center text-start">
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">nama</h6>
                                    <p class="x-small text-muted mb-0">sebagai</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">nama</h6>
                                    <p class="x-small text-muted mb-0">sebagai</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Wakil Ketua Umum --}}
                <div class="tab-pane fade" id="sub-wku">
                    <div class="row g-4 text-start">
                        @php
                            $wku_list = [
                                ['nama' => 'NAMA', 'jabatan' => 'jabatan sebagai'],
                                ['nama' => 'NAMA', 'jabatan' => 'jabatan sebagai'],
                                ['nama' => 'NAMA', 'jabatan' => 'Jabatan sebagai'],
                                ['nama' => 'NAMA', 'jabatan' => 'jabatan sebagai'],
                            ];
                        @endphp
                        @foreach ($wku_list as $wku)
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">{{ $wku['nama'] }}</h6>
                                    <p class="x-small text-muted mb-0">{{ $wku['jabatan'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ketua Komite Tetap --}}
                <div class="tab-pane fade" id="sub-komite">
                    <div class="row g-3 text-start">
                        @for ($i = 1; $i <= 6; $i++)
                        <div class="col-lg-4 col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-2 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0" style="width: 40px; height: 40px;"></div>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-0 text-navy" style="font-size: 0.8rem;">NAMA KETUA KOMITE {{ $i }}</h6>
                                    <p style="font-size: 9px;" class="text-muted mb-0">Ketua Komite Tetap Bidang Tertentu</p>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        {{-- DEWAN PENASEHAT --}}
        <div class="tab-pane fade" id="content-penasehat" role="tabpanel">
            <div class="d-flex justify-content-center flex-wrap gap-2 mb-4 nav nav-pills" role="tablist">
                <button class="btn btn-sub-tab active" data-bs-toggle="pill" data-bs-target="#penasehat-ketua" type="button">Ketua</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#penasehat-wakil" type="button">Wakil Ketua</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#penasehat-anggota" type="button">Anggota</button>
            </div>
            
            <div class="tab-content border-container shadow-sm p-4 p-md-5 bg-white rounded-5">
                <div class="tab-pane fade show active" id="penasehat-ketua">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border text-start">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">nama ketua penasehat</h6>
                                    <p class="small text-muted mb-0">tugas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="penasehat-wakil">
                    <div class="row g-4 text-start">
                        @for ($i = 1; $i <= 2; $i++)
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">NAMA WAKIL KETUA PENASEHAT {{ $i }}</h6>
                                    <p class="small text-muted mb-0">Wakil Ketua Dewan Penasehat</p>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>

                <div class="tab-pane fade" id="penasehat-anggota">
                    <div class="row g-4 text-start">
                        @for ($i = 1; $i <= 4; $i++)
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">NAMA ANGGOTA PENASEHAT {{ $i }}</h6>
                                    <p class="small text-muted mb-0">Anggota Dewan Penasehat</p>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        {{-- DEWAN PERTIMBANGAN --}}
        <div class="tab-pane fade" id="content-pertimbangan" role="tabpanel">
            <div class="d-flex justify-content-center flex-wrap gap-2 mb-4 nav nav-pills" role="tablist">
                <button class="btn btn-sub-tab active" data-bs-toggle="pill" data-bs-target="#pertimbangan-ketua" type="button">Ketua</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#pertimbangan-wakil" type="button">Wakil Ketua</button>
                <button class="btn btn-sub-tab" data-bs-toggle="pill" data-bs-target="#pertimbangan-anggota" type="button">Anggota</button>
            </div>

            <div class="tab-content border-container shadow-sm p-4 p-md-5 bg-white rounded-5">
                <div class="tab-pane fade show active" id="pertimbangan-ketua">
                    <div class="row justify-content-center">
                        <div class="col-md-6 text-start">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">NAMA KETUA PERTIMBANGAN</h6>
                                    <p class="small text-muted mb-0">Ketua Dewan Pertimbangan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pertimbangan-wakil">
                    <div class="row g-4 text-start">
                        @for ($i = 1; $i <= 2; $i++)
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">NAMA WAKIL PERTIMBANGAN {{ $i }}</h6>
                                    <p class="small text-muted mb-0">Wakil Ketua Dewan Pertimbangan</p>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
                
                <div class="tab-pane fade" id="pertimbangan-anggota">
                    <div class="row g-4 text-start">
                        @for ($i = 1; $i <= 4; $i++)
                        <div class="col-md-6">
                            <div class="pill-card d-flex align-items-center shadow-sm p-3 bg-white rounded-pill border">
                                <div class="avatar-ring flex-shrink-0"></div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-0 text-navy">NAMA ANGGOTA PERTIMBANGAN {{ $i }}</h6>
                                    <p class="small text-muted mb-0">Anggota Dewan Pertimbangan</p>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling tetap sama sesuai permintaan Anda */
    .container-content { margin-top: -120px; position: relative; z-index: 20; }
    .text-navy { color: #002147; }
    .yellow-divider { width: 60px; height: 5px; background: #ffb400; margin: 15px auto 0; border-radius: 10px; }
    .main-tabs-wrapper .nav-link { color: #555; border: none; transition: 0.3s; }
    .main-tabs-wrapper .nav-link.active { background-color: #002147 !important; color: white !important; }
    .btn-sub-tab { background-color: #ffb400; color: #002147; font-weight: 700; border: none; padding: 10px 20px; border-radius: 8px; font-size: 13px; text-transform: uppercase; }
    .btn-sub-tab.active { background-color: #002147 !important; color: white !important; }
    .pill-card { transition: 0.3s ease; background: #ffffff; cursor: default; }
    .pill-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; border-color: #ffb400 !important; }
    .avatar-ring { width: 50px; height: 50px; border: 3px solid #ffb400; border-radius: 50%; background: #f8f9fa; }
    .x-small { font-size: 11px; display: block; line-height: 1.2; }
    .border-container { min-height: 400px; border-top: 5px solid #ffb400; }
</style>
@endsection