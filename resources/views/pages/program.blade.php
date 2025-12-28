@extends('layouts.main')

@section('content')

<!-- ================= HERO ================= -->
<div class="hero-image position-relative d-flex align-items-center justify-content-center">
    <img src="{{ asset('assets/images/bg3.jpeg') }}"
         class="w-100 h-100 position-absolute top-0 start-0 object-fit-cover">

    <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
</div>

<!-- ================= CONTENT ================= -->
<div class="container container-content pb-5">

    <!-- Judul Utama -->
    <div class="main-title-box shadow-sm text-center">
        <h1 class="fw-bold text-navy">Program</h1>
    </div>

    <!-- Section Program -->
    <div class="mt-5 pt-4">
        <h2 class="text-center fw-bold text-navy mb-5">Program KADIN</h2>

        <div class="row justify-content-center g-4">

            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="card card-program h-100 shadow-sm border-top-orange">
                    <div class="card-body p-4">
                        <div class="program-icon mb-3">🚀</div>
                        <h5 class="fw-bold text-navy">Akselerasi Digitalisasi UMKM</h5>
                        <p class="text-muted small">
                            Fokus pada pendampingan pelaku UMKM untuk adopsi teknologi digital,
                            pemasaran online, dan perluasan akses e-commerce.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-orange-light text-orange">UMKM</span>
                            <span class="badge bg-teal-light text-teal">DIGITAL</span>
                        </div>
                        <a href="#" class="btn-link-program">Lihat Detail Program →</a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="card card-program h-100 shadow-sm border-top-blue">
                    <div class="card-body p-4">
                        <div class="program-icon mb-3">🎓</div>
                        <h5 class="fw-bold text-navy">Link & Match Pendidikan Vokasi</h5>
                        <p class="text-muted small">
                            Menghubungkan pendidikan vokasi dengan kebutuhan industri.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-blue-light text-primary">VOKASI</span>
                            <span class="badge bg-orange-soft-light text-orange-dark">SDM</span>
                        </div>
                        <a href="#" class="btn-link-program-blue">Lihat Detail Program →</a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="card card-program h-100 shadow-sm border-top-green">
                    <div class="card-body p-4">
                        <div class="program-icon mb-3">🍃</div>
                        <h5 class="fw-bold text-navy">Transisi Energi Bersih</h5>
                        <p class="text-muted small">
                            Mendorong investasi EBT dan keberlanjutan (ESG).
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-green-light text-success">EBT</span>
                            <span class="badge bg-orange-light text-orange">INVESTASI</span>
                        </div>
                        <a href="#" class="btn-link-program-green">Lihat Detail Program →</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================= STYLE ================= -->
<style>
/* === NAVBAR OFFSET (WAJIB) === */
body {
    padding-top: 72px; /* tinggi navbar */
}

/* === HERO === */
.hero-image {
    height: 420px;
    width: 100%;
    overflow: hidden;
    margin-top: -72px; /* hero naik & nyatu navbar */
}

.hero-overlay {
    background: rgba(0, 31, 63, 0.65);
    backdrop-filter: blur(1px);
}

/* === CONTENT POSITION === */
.container-content {
    margin-top: -120px;
    position: relative;
    z-index: 10;
}

/* === TITLE BOX === */
.main-title-box {
    background: white;
    padding: 50px 20px;
    border-radius: 16px;
    max-width: 800px;
    margin: 0 auto;
}

/* === COLORS === */
.text-navy {
    color: #011031;
}

/* === CARD === */
.card-program {
    border: none;
    border-radius: 14px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-program:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* === BORDER TOP === */
.border-top-orange { border-top: 5px solid #fd7e14; }
.border-top-blue { border-top: 5px solid #0d6efd; }
.border-top-green { border-top: 5px solid #198754; }

/* === ICON === */
.program-icon {
    font-size: 2.3rem;
}

/* === BADGE === */
.bg-orange-light { background-color: #fff3e0; }
.text-orange { color: #e65100; }
.bg-teal-light { background-color: #e0f2f1; }
.text-teal { color: #00695c; }
.bg-blue-light { background-color: #e3f2fd; }
.bg-orange-soft-light { background-color: #fbe9e7; }
.text-orange-dark { color: #bf360c; }
.bg-green-light { background-color: #e8f5e9; }

/* === LINK === */
.btn-link-program,
.btn-link-program-blue,
.btn-link-program-green {
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: 0.3s;
}

.btn-link-program { color: #fd7e14; }
.btn-link-program-blue { color: #0d6efd; }
.btn-link-program-green { color: #198754; }

.btn-link-program:hover,
.btn-link-program-blue:hover,
.btn-link-program-green:hover {
    padding-left: 6px;
    opacity: 0.8;
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
    .main-title-box {
        padding: 30px 15px;
    }
}
</style>

@endsection