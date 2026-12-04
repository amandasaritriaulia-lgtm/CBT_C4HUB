<form class="card" action="{{ $action }}" method="POST" enctype="multipart/form-data" style="max-width:760px">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    @if ($errors->any())
        <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
    @endif
    <div class="form-group">
        <label for="judul">Judul pengumuman</label>
        <input class="form-control" id="judul" name="judul" type="text"
            value="{{ old('judul', $pengumuman->judul ?? '') }}" maxlength="150" required>
        @error('judul')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="tanggal">Tanggal</label>
        <input class="form-control" id="tanggal" name="tanggal" type="date"
            value="{{ old('tanggal', isset($pengumuman) ? \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('Y-m-d') : now()->format('Y-m-d')) }}"
            required>
        @error('tanggal')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="konten">Isi pengumuman</label>
        <textarea class="form-control" id="konten" name="konten" rows="7" required>{{ old('konten', $pengumuman->konten ?? '') }}</textarea>
        @error('konten')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="gambar">Gambar pengumuman (opsional)</label>
        <input class="form-control" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
        <span class="muted small">JPG, PNG, atau WebP, maksimal 5 MB.</span>
        @if (isset($pengumuman) && $pengumuman->gambar)
            <img class="form-image-preview" src="{{ asset('storage/' . $pengumuman->gambar) }}"
                alt="Gambar pengumuman saat ini">
        @endif
        @error('gambar')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-outline" href="{{ route('admin.dashboard') }}">Kembali</a>
    </div>
</form>
