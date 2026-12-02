@extends('layouts.app')

@section('title', 'Profil Rayon')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <section class="profile-banner">
                <p class="eyebrow">Kenali kami</p>
                <h1>Tentang Rayon Cibedug 4</h1>
                <p>C4 Hub adalah pusat informasi dan kegiatan siswa Rayon Cibedug 4, SMK Wikrama Bogor. Kami bertumbuh bersama melalui kedisiplinan, kepedulian, semangat belajar, dan kebersamaan.</p>
            </section>
            <section class="grid grid-2" style="margin-top:20px">
                <article class="card"><div class="icon-tile">V</div><h2 style="margin:15px 0 8px">Visi rayon</h2><p class="muted">Membangun lingkungan rayon yang nyaman, disiplin, saling menghargai, dan mendukung setiap siswa untuk berkembang.</p></article>
                <article class="card"><div class="icon-tile">M</div><h2 style="margin:15px 0 8px">Misi rayon</h2><ul class="list-clean muted small"><li class="list-row">Menjaga kebersihan dan kerapian lingkungan bersama.</li><li class="list-row">Mendorong budaya belajar dan saling membantu.</li><li class="list-row">Menyampaikan informasi kegiatan secara terbuka.</li></ul></article>
            </section>
            <section class="section">
                <div class="section-heading"><p class="eyebrow">Tim rayon</p><h2>Pembimbing dan pengurus</h2></div>
                <div class="grid grid-3">
                    <article class="card"><div class="icon-tile">P</div><h3 style="margin:13px 0 5px">Pembimbing Rayon</h3><p><strong>Yesy Novita Dewi</strong></p><p class="muted small">Pendamping kegiatan dan perkembangan siswa.</p></article>
                    <article class="card"><div class="icon-tile">K</div><h3 style="margin:13px 0 5px">Ketua Rayon</h3><p><strong>Daniyal</strong></p><p class="muted small">Koordinator komunikasi dan kegiatan rayon.</p></article>
                    <article class="card"><div class="icon-tile">S</div><h3 style="margin:13px 0 5px">Siswa Cibedug 4</h3><p class="muted small">Keluarga besar yang tumbuh bersama.</p></article>
                </div>
            </section>
        </div>
    </div>
@endsection
