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
        return view('admin.users.settings', [
            'user' => Auth::user(),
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
            'organization_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        if ($request->hasFile('organization_logo')) {
            if ($user->organization_logo_path) {
                Storage::disk('public')->delete($user->organization_logo_path);
            }

            $validated['organization_logo_path'] = $request->file('organization_logo')
                ->store('organization-logos', 'public');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization_name' => $validated['organization_name'] ?? null,
            'organization_address' => $validated['organization_address'] ?? null,
            'default_signer_name' => $validated['default_signer_name'] ?? null,
            'default_signer_position' => $validated['default_signer_position'] ?? null,
            'organization_logo_path' => $validated['organization_logo_path'] ?? $user->organization_logo_path,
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