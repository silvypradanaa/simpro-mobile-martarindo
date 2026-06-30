<?php

namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\WhatsappService;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('field.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'                 => 'required|string|max:255',
            'phone'                => 'nullable|string|max:20',
            'current_password'     => 'nullable|string',
            'new_password'         => 'nullable|string|min:6|confirmed',
        ]);

        // Cek password lama jika mau ganti password
        $gantiPassword = false;
        if ($request->new_password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
            }
            $user->password = Hash::make($request->new_password);
            $gantiPassword  = true;
        }

        $user->name  = $request->name;
        $user->phone = $request->phone;
        $user->save();

        // ⭐ KIRIM NOTIF WA KE ADMIN JIKA GANTI PASSWORD
        if ($gantiPassword) {
            try {
                $pesan = "🔐 *INFO GANTI PASSWORD*\n\n"
                       . "User berikut telah mengganti password:\n"
                       . "👤 Nama: *{$user->name}*\n"
                       . "🎯 Role: " . ucfirst($user->role) . "\n"
                       . "📱 No HP: " . ($user->phone ?? '-') . "\n"
                       . "🕐 Waktu: " . now()->format('d M Y H:i') . "\n\n"
                       . "Jika ini bukan tindakan yang sah, segera periksa akun tersebut.";

                WhatsappService::send(env('ADMIN_WA'), $pesan);
            } catch (\Exception $e) {
                \Log::error('Gagal kirim WA ganti password: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}