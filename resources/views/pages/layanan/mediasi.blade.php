@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto */
    .hero-mediasi {
        position: relative;
        height: 400px;
        background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Kartu Putih Melayang */
    .floating-card {
        position: absolute;
        bottom: -40px;
        background: white;
        width: 80%;
        max-width: 800px;
        padding: 40px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
        z-index: 10;
    }

    .floating-card h1 {
        color: #011031;
        font-weight: 800;
        font-size: 1.8rem;
        margin: 0;
    }

    /* Konten Body */
    .content-section {
        margin-top: 100px;
        padding-bottom: 60px;
    }

    .desc-text {
        text-align: justify;
        color: #333;
        line-height: 1.8;
        margin-bottom: 50px;
    }

    /* Header Tugas Pokok */
    .tugas-header {
        background: linear-gradient(to right, #4a3a63, #8a6352);
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 30px;
    }

    /* List Item Style */
    .task-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 25px;
        gap: 20px;
    }

    .circle-icon {
        min-width: 45px;
        height: 45px;
        background-color: #555;
        border-radius: 50%;
    }

    .task-content h5 {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 5px;
        color: #111;
    }

    .task-content p {
        font-size: 0.95rem;
        color: #444;
        text-align: justify;
    }

    /* Footer Info Bar */
    .info-footer-bar {
        background-color: #011031;
        padding: 20px 0;
        text-align: center;
    }

    .btn-info-lanjut {
        background-color: #ffc107;
        color: #000;
        font-weight: bold;
        padding: 8px 30px;
        border-radius: 5px;
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .floating-card h1 { font-size: 1.4rem; }
        .floating-card { width: 95%; }
    }
</style>

<section class="hero-mediasi">
    <div class="floating-card">
        <h1>Lembaga Mediasi Sengketa Bisnis<br>Kadin Indonesia</h1>
    </div>
</section>

<section class="container content-section">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <p class="desc-text">
                Lembaga Mediasi Sengketa Bisnis Kadin Indonesia adalah salah satu fasilitas hukum organisasi yang akan dirasakan manfaatnya untuk dunia usaha Indonesia, khususnya perusahaan yang dalam kondisi bersengketa bisnis. Memiliki tujuan untuk menciptakan lembaga alternatif penyelesaian sengketa yang profesional, kredibel, dan menjadi pilihan utama bagi dunia usaha dengan manajemen peradilan yang transparan serta independen. Pertumbuhan jumlah sengketa bisnis yang berkembang seiring dengan kompleksitas pasar dan aktivitas bisnis menegaskan perlunya lembaga mediasi yang tangguh untuk menangani sengketa.
            </p>

            <div class="tugas-header">
                <h5>Tugas Pokok<br>Lembaga Mediasi Sengketa Bisnis</h5>
                <small>Kadin Indonesia</small>
            </div>

            <div class="task-list mb-5">
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content"><p class="mt-2">Memberikan pelayanan mediasi</p></div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content"><p class="mt-2">Melakukan akreditasi dan sertifikasi mediator</p></div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content"><p class="mt-2">Menyelenggarakan pelatihan calon mediator</p></div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content"><p class="mt-2">Melakukan kerjasama dengan lembaga mediasi nasional maupun internasional</p></div>
                </div>
            </div>

            <div class="tugas-header">
                <h5>Tugas Pokok<br>Lembaga Mediasi Sengketa Bisnis</h5>
                <small>Kadin Indonesia</small>
            </div>

            <div class="task-list">
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content">
                        <h5>Penyelesaian Sengketa yang Cepat dan Efisien</h5>
                        <p>Lembaga Mediasi Kadin Indonesia menyediakan mekanisme penyelesaian sengketa yang lebih cepat daripada melalui pengadilan formal. Hal ini akan membantu mengurangi biaya dan daya yang terkait dengan proses hukum yang panjang dan rumit.</p>
                    </div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content">
                        <h5>Kemandirian dalam Penyelesaian Sengketa</h5>
                        <p>Dengan memiliki lembaga mediasi sendiri, para pelaku bisnis yang merupakan anggota Kadin dapat merasa lebih mandiri dalam menyelesaikan sengketa yang mereka hadapi di antara mereka. Anggota Kadin dapat memanfaatkan lembaga mediasi yang mereka bangun oleh Kadin sendiri tanpa harus bergantung pada lembaga mediasi eksternal.</p>
                    </div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content">
                        <h5>Kerahasiaan Terjamin</h5>
                        <p>Mediasi bersifat rahasia, yang membuat pelaku sengketa memiliki kontrol lebih besar atas hasil penyelesaiannya. Hal ini membantu menjaga kerahasiaan informasi bisnis dan mencapai kesepakatan yang memenuhi kebutuhan dan kepentingan masing-masing pihak.</p>
                    </div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content">
                        <h5>Akses yang Lebih Mudah untuk UMKM</h5>
                        <p>Bagi UMKM yang sering kali terbatas dalam sumber daya dan pemahaman hukum, akses ke lembaga mediasi yang dibentuk oleh Kadin Indonesia ini dapat menjadi nilai tambah. Dengan demikian, para pelaku usaha UMKM dapat menyelesaikan sengketa bisnis tanpa perlu mengeluarkan biaya dan waktu yang besar dibanding secara hukum formal.</p>
                    </div>
                </div>
                <div class="task-item">
                    <div class="circle-icon"></div>
                    <div class="task-content">
                        <h5>Pemeliharaan Hubungan Bisnis</h5>
                        <p>Mediasi membantu meminimalisir konflik dan memperbaiki hubungan antara para pihak yang terlibat dalam sengketa. Dengan demikian, Lembaga Mediasi Kadin Indonesia dapat membantu memelihara kerjasama dan hubungan baik di antara anggotanya, yang kemudian dapat meningkatkan stabilitas dan pertumbuhan bisnis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="info-footer-bar">
    <a href="#" class="btn-info-lanjut">Info Lebih Lanjut</a>
</div>

@endsection