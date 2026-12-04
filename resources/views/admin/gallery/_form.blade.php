<form class="card" action="{{ $action }}" method="POST" enctype="multipart/form-data" style="max-width:760px">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    @if ($errors->any())
        <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
    @endif
    <div class="form-group">
        <label for="judul">Judul foto</label>
        <input class="form-control" id="judul" name="judul" type="text"
            value="{{ old('judul', $fotoGaleri->judul ?? '') }}" maxlength="150" required>
        @error('judul')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="kategori">Kategori (opsional)</label>
        <input class="form-control" id="kategori" name="kategori" type="text"
            value="{{ old('kategori', $fotoGaleri->kategori ?? '') }}" maxlength="50">
        @error('kategori')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="deskripsi">Keterangan (opsional)</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $fotoGaleri->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group">
        <label for="gambar">File foto{{ isset($fotoGaleri) ? ' baru (opsional)' : '' }}</label>
        <input class="form-control" id="gambar" name="gambar" type="file"
            accept="image/jpeg,image/png,image/webp" {{ isset($fotoGaleri) ? '' : 'required' }}>
        <span class="muted small">JPG, PNG, atau WebP, maksimal 5 MB.</span>
        @if (isset($fotoGaleri))
            <img class="form-image-preview" src="{{ $fotoGaleri->gambar_url }}"
                alt="Foto galeri saat ini">
        @endif
        @error('gambar')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-outline" href="{{ route('admin.gallery.index') }}">Kembali</a>
    </div>
</form>
