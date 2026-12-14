<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Models\AdminActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteContentController extends Controller
{
    public const SECTIONS = [
        'vision' => 'Visi',
        'mission' => 'Misi',
        'profile' => 'Profil YN Hijab Fashion',
        'why_us' => 'Mengapa Memilih Kami',
        'owner' => 'Profil Owner',
        'contact_intro' => 'Pengantar Kontak',
        'contact_instagram' => 'Kontak Instagram',
        'contact_tiktok' => 'Kontak TikTok',
        'contact_whatsapp' => 'Kontak WhatsApp',
    ];

    public function index()
    {
        $usedSections = SiteContent::pluck('section')->all();
        return view('admin-content', [
            'contents' => SiteContent::orderBy('section')->get(),
            'sections' => self::SECTIONS,
            'availableSections' => array_diff_key(self::SECTIONS, array_flip($usedSections)),
        ]);
    }

    public function create()
    {
        $usedSections = SiteContent::pluck('section')->all();
        $sections = array_diff_key(self::SECTIONS, array_flip($usedSections));
        if (empty($sections)) {
            return redirect()->route('admin.content.index')->with('success', 'Semua bagian website sudah memiliki konten. Hapus salah satu konten jika ingin membuatnya kembali.');
        }
        return view('admin-content-form', ['content' => new SiteContent(), 'sections' => $sections]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $request->file('image')?->store('site-content', 'public');
        $content = SiteContent::create($data);
        $section = self::SECTIONS[$content->section] ?? $content->section;
        AdminActivity::record('content.created', 'Konten ditambahkan: ' . $section);

        return redirect()->route('admin.content.index')->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(SiteContent $content)
    {
        return view('admin-content-form', ['content' => $content, 'sections' => self::SECTIONS]);
    }

    public function update(Request $request, SiteContent $content)
    {
        $data = $this->validated($request, $content);
        unset($data['image']);
        if ($request->hasFile('image')) {
            if ($content->image) Storage::disk('public')->delete($content->image);
            $data['image'] = $request->file('image')->store('site-content', 'public');
        }
        $content->update($data);
        $section = self::SECTIONS[$content->section] ?? $content->section;
        AdminActivity::record('content.updated', 'Konten diperbarui: ' . $section);

        return redirect()->route('admin.content.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(SiteContent $content)
    {
        if ($content->image) Storage::disk('public')->delete($content->image);
        $content->delete();
        AdminActivity::record('content.deleted', 'Konten dihapus: ' . $section);

        return redirect()->route('admin.content.index')->with('success', 'Konten berhasil dihapus.');
    }

    private function validated(Request $request, ?SiteContent $content = null): array
    {
        $sectionRule = 'required|in:' . implode(',', array_keys(self::SECTIONS));
        if ($content && $request->input('section') === $content->section) {
            $sectionRule .= '|unique:site_contents,section,' . $content->id;
        } else {
            $sectionRule .= '|unique:site_contents,section';
        }

        return $request->validate([
            'section' => $sectionRule,
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'url' => 'nullable|url|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }
}
