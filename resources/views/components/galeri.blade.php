<style>
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .gallery-item {
        background: #FFF;
        border-radius: 14px;
        border: 1px solid #E2E8F0;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        flex-direction: column;
    }
    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(0,0,0,0.08);
    }
    .gallery-img-wrap {
        width: 100%;
        height: 210px;
        position: relative;
        overflow: hidden;
        background: #E2E8F0;
    }
    .gallery-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .gallery-item:hover .gallery-img-wrap img {
        transform: scale(1.05);
    }
    .gallery-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(6, 78, 59, 0.85);
        color: #FFF;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(4px);
    }
    .gallery-content { padding: 16px 18px 20px; }
    .gallery-content h4 { font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 6px; }
    .gallery-content p { font-size: 13px; color: #64748B; line-height: 1.5; }
</style>

<div id="galeri" style="margin-bottom:60px;">
    <div class="section-head">
        <span class="section-tag">Dokumentasi & Memori</span>
        <h2 class="section-title">Galeri Rayon Cibedug 4</h2>
        <p style="color:#64748B; font-size:14px;">Momen kebersamaan, pembinaan karakter, dan kegiatan santri Cibedug 4.</p>
    </div>

    <div class="gallery-grid">
        <div class="gallery-item">
            <div class="gallery-img-wrap">
                <span class="gallery-badge">Pembinaan</span>
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=700&q=80" alt="Matrikulasi Rayon">
            </div>
            <div class="gallery-content">
                <h4>Matrikulasi & Pengajian Rutin</h4>
                <p>Pembiasaan salat dhuha dan penguatan adab santri Cibedug 4 setiap pekan.</p>
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-img-wrap">
                <span class="gallery-badge">Kedisiplinan</span>
                <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=700&q=80" alt="Piket Kebersihan Lingkungan">
            </div>
            <div class="gallery-content">
                <h4>Aksi Bersih Lingkungan</h4>
                <p>Gotong royong rutin petugas piket menjaga kerapihan area rayon dan sekolah.</p>
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-img-wrap">
                <span class="gallery-badge">Akademik</span>
                <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=700&q=80" alt="Belajar & Coding Bareng">
            </div>
            <div class="gallery-content">
                <h4>Study Club & Kolaborasi IT</h4>
                <p>Belajar bersama dan mentoring antar angkatan menjelang ujian produktif.</p>
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-img-wrap">
                <span class="gallery-badge">Kebersamaan</span>
                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=700&q=80" alt="Temu Akrab & Rapat Rayon">
            </div>
            <div class="gallery-content">
                <h4>Evaluasi & Temu Akrab Pemis</h4>
                <p>Diskusi santai dan evaluasi kedisiplinan bulanan bersama pembimbing siswa.</p>
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-img-wrap">
                <span class="gallery-badge">Event</span>
                <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=700&q=80" alt="Gebyar Rayon">
            </div>
            <div class="gallery-content">
                <h4>Gebyar Rayon & Classmeeting</h4>
                <p>Keseruan delegasi santri Cibedug 4 saat mengikuti kompetisi antarrayon.</p>
            </div>
        </div>

        <div class="gallery-item">
            <div class="gallery-img-wrap">
                <span class="gallery-badge">Keluarga Besar</span>
                <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=700&q=80" alt="Foto Bersama Angkatan">
            </div>
            <div class="gallery-content">
                <h4>Solidaritas Tanpa Batas</h4>
                <p>Foto bersama satu rayon Cibedug 4 untuk memupuk kekeluargaan santri.</p>
            </div>
        </div>
    </div>
</div>
