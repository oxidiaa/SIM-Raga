<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gor;
use App\Models\GorStaff;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $query = User::with(['role', 'assignedGors']);
        if ($request->filled('role')) {
            $query->whereHas('role', fn ($q) => $q->where('name', $request->input('role')));
        }
        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::all();
        $gors = Gor::all();

        return view('admin.users.index', compact('users', 'roles', 'gors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role_id' => ['required', 'exists:roles,id'],
            'gor_id' => ['nullable', 'exists:gor,id'],
            'position' => ['nullable', 'string', 'max:100'],
            'password' => ['required', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role_id' => $data['role_id'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        if (! empty($data['gor_id'])) {
            GorStaff::create([
                'user_id' => $user->id,
                'gor_id' => $data['gor_id'],
                'position' => $data['position'] ?? 'Petugas / Admin GOR',
                'is_active' => true,
            ]);
        }

        $this->activityLogService->log('user.created', $user, "Membuat akun {$user->email}.");

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $user->update(['is_active' => ! $user->is_active]);
        $this->activityLogService->log('user.toggled', $user, "Status akun {$user->email} diubah menjadi " . ($user->is_active ? 'Aktif' : 'Nonaktif'));

        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }
}
