<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserSettingController extends Controller
{
    public function edit(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('admin.users.settings', [
            'user' => $user,
            'logoSlots' => $user->resolvedOrganizationLogos(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'organization_address' => ['nullable', 'string', 'max:500'],
            'default_signer_name' => ['nullable', 'string', 'max:255'],
            'default_signer_position' => ['nullable', 'string', 'max:255'],
            'organization_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'organization_logos' => ['nullable', 'array'],
            'organization_logos.*' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_logos' => ['nullable', 'array'],
            'remove_logos.*' => ['nullable', 'boolean'],
        ]);

        $slots = $user->resolvedOrganizationLogos();
        $removeFlags = $request->input('remove_logos', []);

        $hasExistingOfficialLogo = !empty($slots[1]);
        $hasUploadedOfficialLogo = $request->hasFile('organization_logos.1') || $request->hasFile('organization_logo');

        if (!$hasExistingOfficialLogo && !$hasUploadedOfficialLogo) {
            return back()->withInput()->withErrors([
                'organization_logos.1' => 'Logo Instansi Resmi wajib diisi.',
            ]);
        }

        for ($slot = 1; $slot <= 4; $slot++) {
            $shouldRemove = $slot > 1 && !empty($removeFlags[$slot]);
            $uploadedFile = $request->file("organization_logos.{$slot}");

            if ($slot === 1 && !$uploadedFile && $request->hasFile('organization_logo')) {
                $uploadedFile = $request->file('organization_logo');
            }

            if ($shouldRemove && !$uploadedFile && !empty($slots[$slot])) {
                Storage::disk('public')->delete($slots[$slot]);
                $slots[$slot] = null;
            }

            if ($uploadedFile) {
                if (!empty($slots[$slot])) {
                    Storage::disk('public')->delete($slots[$slot]);
                }

                $slots[$slot] = $uploadedFile->store('organization-logos', 'public');
            }
        }

        $firstLogo = collect($slots)->first(fn ($path) => !empty($path));

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization_name' => $validated['organization_name'] ?? null,
            'organization_address' => $validated['organization_address'] ?? null,
            'default_signer_name' => $validated['default_signer_name'] ?? null,
            'default_signer_position' => $validated['default_signer_position'] ?? null,
            'organization_logos' => $slots,
            'organization_logo_path' => $firstLogo,
        ]);

        return back()->with('status', 'Pengaturan akun dan profil instansi berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Password berhasil diperbarui.');
    }
}
