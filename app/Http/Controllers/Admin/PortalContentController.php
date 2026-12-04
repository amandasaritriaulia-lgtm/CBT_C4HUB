<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortalContentController extends Controller
{
    private const SECTIONS = [
        'statistik' => 'Statistik beranda',
        'piket' => 'Jadwal piket',
        'pengurus' => 'Tim rayon',
        'prestasi' => 'Prestasi rayon',
    ];

    private const STAT_SOURCES = [
        '' => 'Nilai manual',
        'students' => 'Jumlah akun siswa',
        'piket_days' => 'Jumlah hari piket',
        'announcements' => 'Jumlah pengumuman',
        'schedules' => 'Jumlah jadwal kegiatan',
        'gallery' => 'Jumlah foto galeri',
    ];

    public function index(string $section): View
    {
        $this->ensureSectionExists($section);
        $portalContents = PortalContent::query()
            ->where('section', $section)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20);

        return view('admin.portal-content.index', [
            'section' => $section,
            'sectionLabel' => self::SECTIONS[$section],
            'portalContents' => $portalContents,
        ]);
    }

    public function create(string $section): View
    {
        $this->ensureSectionExists($section);

        return view('admin.portal-content.create', [
            'section' => $section,
            'sectionLabel' => self::SECTIONS[$section],
            'sources' => self::STAT_SOURCES,
        ]);
    }

    public function store(Request $request, string $section): RedirectResponse
    {
        $this->ensureSectionExists($section);
        $validated = $request->validate($this->rules($section));
        $image = $this->storeImage($request);

        if ($image === false) {
            return back()->withInput()->withErrors(['image' => 'Gambar gagal disimpan. Silakan coba lagi.']);
        }

        $validated['section'] = $section;
        $validated['image'] = $image;
        PortalContent::query()->create($validated);

        return redirect()->route('admin.portal-content.index', $section)->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(string $section, PortalContent $portalContent): View
    {
        $this->ensureContentMatchesSection($section, $portalContent);

        return view('admin.portal-content.edit', [
            'section' => $section,
            'sectionLabel' => self::SECTIONS[$section],
            'portalContent' => $portalContent,
            'sources' => self::STAT_SOURCES,
        ]);
    }

    public function update(Request $request, string $section, PortalContent $portalContent): RedirectResponse
    {
        $this->ensureContentMatchesSection($section, $portalContent);
        $validated = $request->validate($this->rules($section));
        $oldImage = $portalContent->image;
        $image = $this->storeImage($request);

        if ($image === false) {
            return back()->withInput()->withErrors(['image' => 'Gambar gagal disimpan. Silakan coba lagi.']);
        }

        if ($image === null) {
            unset($validated['image']);
        } else {
            $validated['image'] = $image;
        }

        $portalContent->update($validated);

        if ($image !== null) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()->route('admin.portal-content.index', $section)->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(string $section, PortalContent $portalContent): RedirectResponse
    {
        $this->ensureContentMatchesSection($section, $portalContent);
        $this->deleteStoredImage($portalContent->image);
        $portalContent->delete();

        return redirect()->route('admin.portal-content.index', $section)->with('success', 'Konten berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(string $section): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'in:students,piket_days,announcements,schedules,gallery'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ];

        if ($section === 'piket') {
            $rules['subtitle'] = ['required', 'string', 'max:150'];
        }

        if ($section !== 'statistik') {
            $rules['source'] = ['nullable', 'prohibited'];
        }

        return $rules;
    }

    private function ensureSectionExists(string $section): void
    {
        abort_unless(array_key_exists($section, self::SECTIONS), 404);
    }

    private function ensureContentMatchesSection(string $section, PortalContent $portalContent): void
    {
        $this->ensureSectionExists($section);
        abort_unless($portalContent->section === $section, 404);
    }

    private function storeImage(Request $request): string|false|null
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->storePublicly('portal-content', 'public');
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path !== null && str_starts_with($path, 'portal-content/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
