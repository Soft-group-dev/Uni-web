<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use RealRashid\SweetAlert\Facades\Alert;

class PermissionController extends Controller
{
    // 🔹 Adminlar ro‘yxati
    public function index()
    {
        $users = User::with('roles')->paginate(4);
        return view('back-end.admin.index', compact('users'));
    }

    // 🔹 Yangi admin yaratish formasi
    public function create()
    {
        $roles = Role::all();
        return view('back-end.admin.create', compact('roles'));
    }

    // 🔹 Admin saqlash
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'roles' => 'required|array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        $user->syncRoles($request->roles);

        Alert::success('Muvaffaqiyatli', 'Yangi admin qo‘shildi va roli biriktirildi.');
        return redirect()->route('users.index');
    }

    // 🔹 Adminni tahrirlash
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('back-end.admin.edit', compact('user', 'roles'));
    }

    // 🔹 Rolni yangilash
    public function update(Request $request, $id)
    {
        $request->validate([
            'roles' => 'required|array'
        ]);

        $user = User::findOrFail($id);
        $user->syncRoles($request->roles);

        Alert::success('Yangilandi', 'Foydalanuvchi roli muvaffaqiyatli yangilandi.');
        return redirect()->route('users.index');
    }

    // 🔹 Adminni o‘chirish
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // SuperAdminni o‘chirib bo‘lmaydi
        if ($user->hasRole('SuperAdmin')) {
            Alert::error('Xatolik', 'SuperAdminni o‘chirib bo‘lmaydi.');
            return back();
        }

        $user->delete();

        Alert::success('O‘chirildi', 'Foydalanuvchi muvaffaqiyatli o‘chirildi.');
        return redirect()->route('users.index');
    }
}
