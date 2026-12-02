<form class="card" action="{{ $action }}" method="POST" style="max-width:760px">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    @if ($errors->any())
        <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
    @endif
    <div class="form-group">
        <label for="judul">Nama kegiatan</label>
        <input class="form-control" id="judul" name="judul" type="text"
            value="{{ old('judul', $jadwalKegiatan?->judul ?? '') }}" maxlength="150" required>
        @error('judul')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input class="form-control" id="tanggal" name="tanggal" type="date"
                value="{{ old('tanggal', $jadwalKegiatan?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                required>
            @error('tanggal')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input class="form-control" id="kategori" name="kategori" type="text"
                value="{{ old('kategori', $jadwalKegiatan?->kategori ?? '') }}" maxlength="50" required>
            @error('kategori')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="waktu_mulai">Waktu mulai</label>
            <input class="form-control" id="waktu_mulai" name="waktu_mulai" type="time"
                value="{{ old('waktu_mulai', $jadwalKegiatan ? substr($jadwalKegiatan->waktu_mulai, 0, 5) : '08:00') }}"
                required>
            @error('waktu_mulai')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="waktu_selesai">Waktu selesai (opsional)</label>
            <input class="form-control" id="waktu_selesai" name="waktu_selesai" type="time"
                value="{{ old('waktu_selesai', $jadwalKegiatan?->waktu_selesai ? substr($jadwalKegiatan->waktu_selesai, 0, 5) : '') }}">
            @error('waktu_selesai')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="form-group">
        <label for="lokasi">Lokasi</label>
        <input class="form-control" id="lokasi" name="lokasi" type="text"
            value="{{ old('lokasi', $jadwalKegiatan?->lokasi ?? '') }}" maxlength="150" required>
        @error('lokasi')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="deskripsi">Keterangan (opsional)</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" maxlength="2000">{{ old('deskripsi', $jadwalKegiatan?->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-outline" href="{{ route('admin.schedule.index') }}">Kembali</a>
    </div>
</form>
