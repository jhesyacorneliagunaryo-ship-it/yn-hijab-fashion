<?php

namespace App\Http\Controllers;

use App\Models\AdminProfile;
use App\Models\AdminActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $profile = AdminProfile::first();
        return view('admin-account', [
            'name' => $profile->name ?? session('admin_name', 'Administrator'),
            'email' => $profile->email ?? session('admin_email', config('admin.email')),
        ]);
    }

    public function update(Request $request)
    {
        $profile = AdminProfile::first();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('admin_profiles', 'email')->ignore($profile?->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $record = $profile ?? new AdminProfile();
        $record->name = $data['name'];
        $record->email = $data['email'];
        if (!empty($data['password'])) $record->password = Hash::make($data['password']);
        elseif (!$profile) $record->password = Hash::make((string) config('admin.password'));
        $record->save();

        $request->session()->put(['admin_name' => $record->name, 'admin_email' => $record->email]);
        AdminActivity::record('admin.updated', 'Profil admin diperbarui.');
        return redirect()->route('admin.dashboard')->with('success', 'Profil admin berhasil diperbarui.');
    }
}
