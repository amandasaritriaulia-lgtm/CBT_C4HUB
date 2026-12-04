<form class="card" action="{{ $action }}" method="POST" enctype="multipart/form-data" style="max-width:760px">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    @if ($errors->any())
        <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
    @endif
    <div class="form-group">
        <label for="title">
            @if ($section === 'piket')
                Hari piket
            @elseif ($section === 'statistik')
                Label statistik
            @elseif ($section === 'pengurus')
                Jabatan / peran
            @elseif ($section === 'prestasi')
                Nama prestasi
            @endif
        </label>
        <input class="form-control" id="title" name="title" type="text"
            value="{{ old('title', $portalContent?->title) }}" maxlength="150" required>
        @error('title')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    @if ($section === 'piket' || $section === 'pengurus' || $section === 'prestasi')
        <div class="form-group">
            <label for="subtitle">
                {{ $section === 'piket' ? 'Nama petugas' : ($section === 'pengurus' ? 'Nama anggota' : 'Kategori') }}
            </label>
            <input class="form-control" id="subtitle" name="subtitle" type="text"
                value="{{ old('subtitle', $portalContent?->subtitle) }}" maxlength="150"
                {{ $section === 'piket' ? 'required' : '' }}>
            @error('subtitle')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    @endif
    @if ($section === 'statistik')
        <div class="form-group">
            <label for="content">Nilai statistik (untuk nilai manual)</label>
            <input class="form-control" id="content" name="content" type="text"
                value="{{ old('content', $portalContent?->content) }}" maxlength="2000">
            @error('content')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="source">Sumber nilai statistik</label>
            <select class="form-control" id="source" name="source">
                @foreach ($sources as $value => $label)
                    <option value="{{ $value }}" @selected(old('source', $portalContent?->source ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('source')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    @elseif ($section === 'pengurus' || $section === 'prestasi')
        <div class="form-group">
            <label for="content">{{ $section === 'pengurus' ? 'Keterangan tugas' : 'Deskripsi prestasi' }}</label>
            <textarea class="form-control" id="content" name="content" rows="4" maxlength="2000">{{ old('content', $portalContent?->content) }}</textarea>
            @error('content')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    @endif
    <div class="form-group">
        <label for="sort_order">Urutan tampil</label>
        <input class="form-control" id="sort_order" name="sort_order" type="number" min="0" max="65535"
            value="{{ old('sort_order', $portalContent?->sort_order ?? 0) }}" required>
        @error('sort_order')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
    @if ($section === 'pengurus' || $section === 'prestasi')
        <div class="form-group">
            <label for="image">Foto (opsional)</label>
            <input class="form-control" id="image" name="image" type="file"
                accept="image/jpeg,image/png,image/webp">
            <span class="muted small">JPG, PNG, atau WebP, maksimal 5 MB.</span>
            @if ($portalContent?->image)
                <img class="form-image-preview" src="{{ asset('storage/' . $portalContent->image) }}"
                    alt="Foto {{ $portalContent->title }}">
            @endif
            @error('image')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    @endif
    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-outline" href="{{ route('admin.portal-content.index', $section) }}">Kembali</a>
    </div>
</form>
