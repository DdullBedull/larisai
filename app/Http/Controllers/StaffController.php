<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $staff = User::where('shop_id', $request->user()->shop_id)
            ->whereIn('role', ['kasir', 'gudang'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('staff.index', compact('staff'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['kasir', 'gudang'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'], // di-hash otomatis oleh cast
            'shop_id' => $request->user()->shop_id,
        ]);

        return redirect()->route('staff.index')
            ->with('status', "Akun {$data['name']} berhasil dibuat.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        // hanya staf di kedai ini, dan jangan pernah hapus pemilik
        abort_unless(
            $user->shop_id === $request->user()->shop_id && $user->role !== 'pemilik',
            403
        );

        $user->delete();

        return redirect()->route('staff.index')
            ->with('status', "Akun {$user->name} dihapus.");
    }
}