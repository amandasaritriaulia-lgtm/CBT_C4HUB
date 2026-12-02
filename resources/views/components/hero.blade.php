<style>
    .hero {
        background: linear-gradient(135deg, #0A2540 0%, #0369A1 60%, #0284C7 100%);
        color: #FFF;
        padding: 70px 0 60px;
        border-radius: 0 0 32px 32px;
        margin-bottom: 50px;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.15);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
        backdrop-filter: blur(4px);
    }
    .hero-title { font-size: 42px; font-weight: 800; line-height: 1.2; margin-bottom: 16px; }
    .hero-desc { font-size: 17px; color: #E0F2FE; max-width: 650px; margin-bottom: 30px; font-weight: 400; }
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        background: #FFF;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 25px rgba(2,132,199,0.08);
        margin-top: 40px;
    }
    .stat-item { text-align: center; border-right: 1px solid #E2E8F0; }
    .stat-item:last-child { border-right: none; }
    .stat-num { font-size: 28px; font-weight: 800; color: #0284C7; }
    .stat-lbl { font-size: 13px; color: #64748B; font-weight: 600; margin-top: 4px; }
</style>

<div class="hero">
    <div class="container">
        <div class="hero-badge">
            <span style="color:#38BDF8;">●</span> Portal Resmi Rayon Cibedug 4 • SMK Wikrama Bogor
        </div>
        <h1 class="hero-title">Keluarga Besar<br><span style="color:#38BDF8;">Rayon Cibedug 4</span></h1>
        <p class="hero-desc">
            Wadah pembinaan kedisiplinan, adab, dan kebersamaan santri SMK Wikrama Bogor. Memadukan ilmu yang amaliah, amal yang ilmiah, dan akhlakul karimah.
        </p>
        <div style="display:flex; gap:12px;">
            <a href="#pengumuman" class="btn-main" style="background:#FFF; color:#0369A1; font-weight:800;">Lihat Pengumuman</a>
            <a href="#piket" class="btn-outline" style="border-color:rgba(255,255,255,0.5); color:#FFF;">Jadwal Piket Harian</a>
        </div>

        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-num">32</div>
                <div class="stat-lbl">Siswa Aktif</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#059669;">100%</div>
                <div class="stat-lbl">Kehadiran Matrikulasi</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">5 Hari</div>
                <div class="stat-lbl">Piket Disiplin</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#2563EB;">CIB 4</div>
                <div class="stat-lbl">Identitas Rayon</div>
            </div>
        </div>
    </div>
</div>
