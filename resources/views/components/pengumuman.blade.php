<div id="pengumuman" style="margin-bottom:60px;">
    <div class="section-head">
        <span class="section-tag" style="color:#2563EB;">Papan Informasi</span>
        <h2 class="section-title">Kabar & Pengumuman Rayon</h2>
        <p style="color:#64748B; font-size:14px;">Agenda penting, jadwal kegiatan, dan pengumuman pembimbing rayon.</p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:20px;">
        @forelse($pengumumans as $item)
            <div class="card-box" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div
                        style="display:inline-block; background:#EFF6FF; color:#1D4ED8; font-size:11px; font-weight:700; padding:4px 10px; border-radius:20px; margin-bottom:12px;">
                        📅 {{ date('d F Y', strtotime($item->tanggal)) }}
                    </div>
                    <h3 style="font-size:17px; font-weight:700; color:#0F172A; margin-bottom:8px;">{{ $item->judul }}
                    </h3>
                    <p style="font-size:13px; color:#64748B; line-height:1.6;">{{ Str::limit($item->konten, 90) }}</p>
                </div>
                <div
                    style="margin-top:16px; padding-top:12px; border-top:1px solid #F1F5F9; font-size:12px; color:#0284C7; font-weight:700;">
                    Informasi Resmi Rayon &rarr;
                </div>
            </div>
        @empty
            <div
                style="grid-column: span 3; text-align:center; padding:40px; background:#FFF; border-radius:12px; border:1px dashed #CBD5E1;">
                <p style="color:#64748B;">Belum ada pengumuman baru yang diterbitkan.</p>
            </div>
        @endforelse
    </div>
</div>
