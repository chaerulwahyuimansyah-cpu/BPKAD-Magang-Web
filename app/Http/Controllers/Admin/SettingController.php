<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Admin;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => WebsiteSetting::map(),
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateInstitution(Request $request)
    {
        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:150'],
            'institution_short' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'website' => ['nullable', 'string', 'max:150'],
            'office_hours' => ['nullable', 'string', 'max:150'],
            'internship_hours' => ['nullable', 'string', 'max:150'],
            'internship_contact' => ['nullable', 'string', 'max:50', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'footer_text' => ['nullable', 'string', 'max:300'],
        ]);

        foreach ($validated as $key => $value) {
            WebsiteSetting::set($key, $value);
        }

        ActivityLog::record(
            'setting.updated',
            'Memperbarui identitas dan kontak instansi.',
            null,
            Auth::guard('admin')->id(),
        );

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan instansi berhasil disimpan.');
    }

    public function updateAccount(Request $request)
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('admins', 'email')->ignore($admin->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password:admin'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if (! empty($validated['password'])) {
            $admin->password = $validated['password'];
        }

        $admin->save();

        ActivityLog::record(
            'account.updated',
            'Memperbarui akun administrator.',
            null,
            $admin->id,
        );

        return redirect()->route('admin.settings.index')->with('success', 'Akun administrator berhasil diperbarui.');
    }
}
