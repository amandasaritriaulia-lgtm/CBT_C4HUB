<style>
    .piket-card {
        background: #FFF;
        border-radius: 14px;
        border: 1px solid #E2E8F0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .piket-header {
        background: linear-gradient(135deg, #0369A1 0%, #0284C7 100%);
        color: #FFF;
        padding: 12px;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        letter-spacing: 0.5px;
    }
    .piket-list { padding: 18px 16px; list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .piket-member {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }
    .piket-avatar {
        width: 28px;
        height: 28px;
        background: #EFF6FF;
        color: #0284C7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
    }
</style>

<div id="piket" style="margin-bottom:60px;">
    <div class="section-head">
        <span class="section-tag" style="color:#0284C7;">Kedisiplinan Harian</span>
        <h2 class="section-title">Jadwal Piket Kebersihan Rayon</h2>
        <p style="color:#64748B; font-size:14px;">Tanggung jawab 3 petugas piket harian untuk menjaga kebersihan dan kerapihan rayon.</p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:16px;">
        @foreach($pikets as $p)
        <div class="piket-card">
            <div class="piket-header">{{ $p['hari'] }}</div>
            <ul class="piket-list">
                @foreach($p['members'] as $m)
                <li class="piket-member">
                    <div class="piket-avatar">{{ substr($m, 0, 1) }}</div>
                    <span>{{ $m }}</span>
                </li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>
</div>
