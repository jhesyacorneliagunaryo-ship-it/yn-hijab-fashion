<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\AdminActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    private const VISIBILITY_KEYS = [
        'show_collection',
        'show_why_us',
        'show_about',
        'show_lookbook',
        'show_gallery',
        'show_owner',
        'show_contact',
    ];

    public function edit()
    {
        return view('admin-settings', ['settings' => SiteSetting::values()]);
    }

    public function update(Request $request)
    {
        $before = SiteSetting::values();
        $data = $request->validate([
            'brand_name' => 'required|string|max:100',
            'brand_tagline' => 'nullable|string|max:150',
            'hero_eyebrow' => 'nullable|string|max:100',
            'hero_title' => 'required|string|max:255',
            'hero_description' => 'nullable|string|max:1200',
            'color_bg' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_section' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_accent' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_text' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'brand_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        foreach ($data as $key => $value) {
            if (in_array($key, ['brand_logo', 'hero_image'], true)) {
                continue;
            }
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach (self::VISIBILITY_KEYS as $key) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->boolean($key) ? '1' : '0']
            );
        }

        foreach (['brand_logo', 'hero_image'] as $key) {
            if (!$request->hasFile($key)) {
                continue;
            }

            $oldPath = SiteSetting::where('key', $key)->value('value');
            $newPath = $request->file($key)->store('site-settings', 'public');
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $newPath]);

            if ($oldPath && !str_starts_with($oldPath, 'images/')) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $fieldLabels = [
            'brand_name' => 'Nama brand', 'brand_tagline' => 'Tagline', 'hero_eyebrow' => 'Label banner',
            'hero_title' => 'Judul banner', 'hero_description' => 'Deskripsi banner',
            'color_bg' => 'Warna latar', 'color_section' => 'Warna bagian', 'color_accent' => 'Warna aksen', 'color_text' => 'Warna teks',
            'show_collection' => 'Bagian koleksi', 'show_why_us' => 'Bagian keunggulan', 'show_about' => 'Bagian tentang',
            'show_lookbook' => 'Bagian lookbook', 'show_gallery' => 'Bagian galeri', 'show_owner' => 'Bagian profil owner', 'show_contact' => 'Bagian kontak',
            'brand_logo' => 'Logo brand', 'hero_image' => 'Foto banner',
        ];
        $changed = [];
        foreach ($data as $key => $value) {
            if (in_array($key, ['brand_logo', 'hero_image'], true)) {
                if ($request->hasFile($key)) $changed[] = $fieldLabels[$key];
                continue;
            }
            if ((string) ($before[$key] ?? '') !== (string) ($value ?? '')) $changed[] = $fieldLabels[$key] ?? $key;
        }
        foreach (self::VISIBILITY_KEYS as $key) {
            if ((string) ($before[$key] ?? '0') !== ($request->boolean($key) ? '1' : '0')) $changed[] = $fieldLabels[$key] ?? $key;
        }
        $description = $changed
            ? 'Pengaturan diperbarui: ' . implode(', ', array_unique($changed))
            : 'Pengaturan tampilan disimpan.';
        AdminActivity::record('settings.updated', $description);
        return redirect()->route('admin.dashboard')->with('success', 'Pengaturan tampilan berhasil disimpan.');
    }
}
