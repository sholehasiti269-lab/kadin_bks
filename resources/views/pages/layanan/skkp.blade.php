@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto */
    .hero-skkp {
        position: relative;
        height: 400px;
        background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: -20px; /* Menyesuaikan jika ada gap dengan navbar */
    }

    /* Kartu Putih Melayang */
    .floating-card-skkp {
        position: absolute;
        bottom: -50px;
        background: white;
        width: 90%;
        max-width: 850px;
        padding: 40px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        text-align: center;
        z-index: 10;
    }

    .floating-card-skkp h1 {
        color: #011031;
        font-weight: 800;
        font-size: 2rem;
        margin: 0;
        text-transform: uppercase;
    }

    /* Konten Body */
    .content-body-skkp {
        margin-top: 100px;
        padding-bottom: 60px;
    }

    .skkp-paragraph {
        color: #333;
        line-height: 1.8;
        font-size: 1rem;
        text-align: justify;
        margin-bottom: 20px;
    }

    .skkp-sub-title {
        font-weight: 700;
        color: #000;
        margin-top: 30px;
        margin-bottom: 15px;
    }

    /* Daftar List */
    .skkp-list {
        padding-left: 20px;
        margin-bottom: 30px;
    }

    .skkp-list li {
        margin-bottom: 8px;
        color: #333;
    }

    /* Tabel */
    .skkp-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .skkp-table th, .skkp-table td {
        border: 1px solid #000;
        padding: 15px;
        text-align: center;
    }

    .skkp-table th {
        font-weight: 800;
        font-size: 1.1rem;
    }

    /* Bar Informasi Biru Bawah */
    .skkp-footer-info {
        background-color: #011031;
        padding: 30px 0;
        color: white;
    }

    .footer-flex-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .footer-text-info {
        font-weight: 600;
        font-size: 0.95rem;
        max-width: 70%;
    }

    .footer-btn-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .btn-skkp-yellow {
        background-color: #ffc107;
        color: #000 !important;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        text-align: center;
        display: block;
    }

    @media (max-width: 768px) {
        .footer-flex-container {
            flex-direction: column;
            text-align: center;
        }
        .footer-text-info {
            max-width: 100%;
        }
    }
</style>

<section class="hero-skkp">
    <div class="floating-card-skkp">
        <h1>Surat Keterangan <br> Kompetensi Perusahaan (SKKP)</h1>
    </div>
</section>

<div class="container content-body-skkp">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <p class="skkp-paragraph">
                Surat Keterangan Kompetensi Perusahaan (SKKP) diterbitkan berdasarkan Undang – Undang Nomor 1 Tahun 1987 tentang Kamar Dagang dan Industri dan Keputusan Presiden Nomor 18 Tahun 2022 tentang Persetujuan Perubahan Anggaran Dasar dan Anggaran Rumah Tangga Kamar Dagang dan Industri.
            </p>
            <p class="skkp-paragraph">
                Diperlukan untuk mengikuti Pelelangan di Instansi Pemerintahan, Badan Usaha Milik Negara / Daerah (BUMN / BUMD) maupun swasta sesuai dengan Kompetensi Bidang dan Sub Bidang dengan Kualifikasi : Besar, Menengah dan Kecil.
            </p>
            <p class="skkp-paragraph">
                Masa berlaku Surat Keterangan Kompetensi Perusahaan (SKKP) adalah 1 tahun dari tanggal penerbitan.
            </p>
            <p class="skkp-paragraph">
                Surat Keterangan Kompetensi Perusahaan (SKKP) ini diterbitkan setelah memenuhi segala persyaratan yang sudah ditentukan dan telah terlebih dahulu terdaftar sebagai Anggota Biasa Kadin di Kadin Kabupaten / Kota di Provinsi Riau.
            </p>

            <h5 class="skkp-sub-title">Persyaratan Penerbitan SKKP Kadin Provinsi Riau :</h5>
            <ol class="skkp-list">
                <li>Harus Memiliki KTA-B Kadin yang masih Berlaku / Aktif</li>
                <li>Akte Pendirian Perusahaan</li>
                <li>NPWP</li>
                <li>Surat Izin Usaha Perdagangan NIB dan Lampiran</li>
                <li>Surat Izin Tempat Usaha (SITU) / Surat Domisili Perusahaan dari Kelurahan</li>
                <li>KTP Direktur Perusahaan</li>
                <li>Pas Photo 3 X 4 (Berwarna) Direktur Penanggung Jawab</li>
                <li>Neraca Perusahaan / Laporan Keuangan Tahun Terakhir</li>
                <li>Susunan Pengurus Perusahaan</li>
                <li>Daftar Pengalaman Perusahaan (Nilai Tertinggi / Copy SPK)</li>
                <li>Susunan Pemilik Modal Perusahaan.</li>
            </ol>

            <h5 class="skkp-sub-title">Biaya Penerbitan SKKP Kadin Kabupaten Bengkalis :</h5>
            <table class="skkp-table">
                <thead>
                    <tr>
                        <th>Kualifikasi</th>
                        <th>Biaya</th>
                        <th>Sub Bidang Pekerjaan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                    <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                    <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<section class="skkp-footer-info">
    <div class="container">
        <div class="footer-flex-container">
            <div class="footer-text-info">
                UNTUK MELIHAT BERKAS PERMOHONAN PENDAFTARAN SKKP DAN SUB BIDANG YANG BISA DITERBITKAN OLEH KADIN PROVINSI RIAU SILAHKAN KLIK TAUTAN
            </div>
            <div class="footer-btn-group">
                <a href="#" class="btn-skkp-yellow">Berkas Permohonan</a>
                <a href="#" class="btn-skkp-yellow">Sub Bidang</a>
            </div>
        </div>
    </div>
</section>

@endsection