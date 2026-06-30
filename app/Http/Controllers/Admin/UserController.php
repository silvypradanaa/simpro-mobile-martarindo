<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // List semua user
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    // Form tambah user
    public function create()
    {
        $projects = Project::where('status', '!=', 'closed')->get();
        return view('admin.users.create', compact('projects'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users',
            'email' => 'nullable|email|max:100|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,direktur,supervisor,mandor',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'is_active' => true,
            // 👇 TAMBAHKAN INI - User yang dibuat admin langsung approved
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        // Assign ke proyek jika ada
        if ($request->has('projects')) {
            $user->projects()->attach($request->projects);
        }

        return redirect()->route('admin.users.index')
                         ->with('success', 'User berhasil ditambahkan!');
    }

    // Detail user
    public function show(User $user)
    {
        $user->load('projects');
        return view('admin.users.show', compact('user'));
    }

    // Form edit user
    public function edit(User $user)
    {
        $projects = Project::where('status', '!=', 'closed')->get();
        $assignedProjects = $user->projects->pluck('id')->toArray();
        return view('admin.users.edit', compact('user', 'projects', 'assignedProjects'));
    }

    // Update user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,'.$user->id,
            'email' => 'nullable|email|max:100|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,direktur,supervisor,mandor',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
        ];

        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Sync proyek dengan assigned_at
        if ($request->has('projects')) {
            $syncData = [];
            foreach ($request->projects as $projectId) {
                $syncData[$projectId] = ['assigned_at' => now()];
            }
            $user->projects()->sync($syncData);
        } else {
            $user->projects()->detach();
        }

        return redirect()->route('admin.users.index')
                         ->with('success', 'User berhasil diupdate!');
    }

    // Hapus user
    public function destroy(User $user)
    {
        // Tidak bisa hapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Tidak dapat menghapus user sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', 'User berhasil dihapus!');
    }

    // ========================================
    // 🆕 APPROVAL SYSTEM METHODS
    // ========================================

    /**
     * Halaman daftar user pending approval
     */
    public function pendingApprovals()
    {
        $pendingUsers = User::where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.users.pending-approvals', compact('pendingUsers'));
    }

    /**
     * Approve user dan set role
     */
    public function approveUser(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:supervisor,mandor',
        ]);

        $user->update([
            'role' => $request->role,
            'is_active' => true,              // 👈 SET AKTIF
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('admin.users.pending-approvals')
                         ->with('success', 'User berhasil disetujui sebagai ' . ucfirst($request->role) . '!');
    }

    /**
     * Reject user
     */
    public function rejectUser(Request $request, User $user)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string',
        ]);

        $user->update([
            'approval_status' => 'rejected',
            'is_active' => false,
        ]);

        // Optional: Kirim email notifikasi rejection
        // Mail::to($user->email)->send(new UserRejected($user, $request->rejection_reason));

        return redirect()->route('admin.users.pending-approvals')
                         ->with('success', 'User berhasil ditolak.');
    }

    /**
     * Reset password user
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Password berhasil direset!');
    }
}