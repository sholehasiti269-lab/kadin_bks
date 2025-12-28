@extends('layouts.main')

@section('content')
<section class="tentang-kadin">
    <h1 class="section-title">Tentang KADIN Bengkalis</h1>
    <p class="section-subtitle">Kamar Dagang dan Industri Kabupaten Bengkalis</p>

    <div class="profil-container">

        <div class="profil-card">
            <img src="{{ asset('assets/images/profil.jpg') }}" alt="Profil KADIN">
        </div>

        <div class="deskripsi-kadin">
            <h2>Profil Singkat</h2>
            <p>
                KADIN Bengkalis merupakan wadah komunikasi, konsultasi, dan kerjasama antar pelaku usaha
                di Kabupaten Bengkalis. Organisasi ini berperan penting dalam mendorong perkembangan ekonomi
                daerah, memperkuat sinergi dunia usaha, serta menjadi mitra strategis pemerintah.
            </p>
            <p>
                Melalui berbagai program dan kegiatan, KADIN Bengkalis berupaya menghadirkan inovasi,
                pengembangan SDM, dan memperkuat daya saing pelaku usaha lokal.
            </p>
        </div>

    </div>
</section>
@endsection
