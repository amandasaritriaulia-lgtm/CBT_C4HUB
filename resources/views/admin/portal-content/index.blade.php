@extends('layouts.app')

@section('title', $sectionLabel)

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Kelola konten rayon</p>
                    <h1>{{ $sectionLabel }}</h1>
                    <p class="muted small">Konten yang disimpan di sini akan langsung ditampilkan pada halaman publik.</p>
                </div>
                <div class="form-actions admin-actions">
                    <a class="button button-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="button button-primary"
                        href="{{ route('admin.portal-content.create', $section) }}">+ Tambah data</a>
                </div>
            </div>

            @if ($portalContents->isEmpty())
                <div class="empty-state">
                    <strong>Belum ada data</strong>
                    <p class="small">Tambahkan konten pertama untuk ditampilkan di halaman publik.</p>
                    <a class="button button-primary button-small"
                        href="{{ route('admin.portal-content.create', $section) }}">Tambah data</a>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Urutan</th>
                                <th>Judul</th>
                                <th>Detail</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($portalContents as $portalContent)
                                <tr>
                                    <td>{{ $portalContent->sort_order }}</td>
                                    <td>
                                        @if ($portalContent->image)
                                            <img class="table-thumbnail"
                                                src="{{ asset('storage/' . $portalContent->image) }}"
                                                alt="{{ $portalContent->title }}">
                                        @endif
                                        <strong>{{ $portalContent->title }}</strong>
                                    </td>
                                    <td>
                                        @if ($portalContent->section === 'statistik' && $portalContent->source)
                                            <span class="badge">{{ $portalContent->source }}</span>
                                        @elseif ($portalContent->subtitle)
                                            <strong>{{ $portalContent->subtitle }}</strong>
                                        @endif
                                        @if ($portalContent->content)
                                            <div class="muted small">{{ \Illuminate\Support\Str::limit($portalContent->content, 90) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="button button-outline"
                                                href="{{ route('admin.portal-content.edit', [$section, $portalContent]) }}">Edit</a>
                                            <form class="inline-form"
                                                action="{{ route('admin.portal-content.destroy', [$section, $portalContent]) }}"
                                                method="POST" onsubmit="return confirm('Hapus konten ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button button-danger" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($portalContents->hasPages())
                    <div class="pagination">{{ $portalContents->links() }}</div>
                @endif
            @endif
        </div>
    </div>
@endsection
