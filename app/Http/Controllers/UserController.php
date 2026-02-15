<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search')) {
            $query->where('Nama', 'like', '%' . $request->search . '%');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nama' => 'required|string',
            'Username' => 'required|string|unique:users,Username',
            'Jenis_Kelamin' => 'required|string',
            'Password' => 'required|string|min:6',
            'Role' => 'required|in:Admin,Petugas,Peminjam',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        $user = new User();
        $user->Nama = $validated['Nama'];
        $user->Username = $validated['Username'];
        $user->Jenis_Kelamin = $validated['Jenis_Kelamin'];
        $user->Password = Hash::make($validated['Password']);
        $user->Role = $validated['Role'];
        $user->Status = $validated['Status'];
        $user->save();

        return response()->json($user, 201);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'Nama' => 'sometimes|required|string',
            'Username' => 'sometimes|required|string|unique:users,Username,' . $id . ',User_Id',
            'Jenis_Kelamin' => 'sometimes|string',
            'Password' => 'nullable|string|min:6', // Changed to nullable
            'Role' => 'sometimes|required|in:Admin,Petugas,Peminjam',
            'Status' => 'sometimes|required|in:Aktif,Nonaktif',
        ]);

        if (isset($validated['Nama'])) $user->Nama = $validated['Nama'];
        if (isset($validated['Username'])) $user->Username = $validated['Username'];
        if (isset($validated['Jenis_Kelamin'])) $user->Jenis_Kelamin = $validated['Jenis_Kelamin'];
        if (!empty($validated['Password'])) $user->Password = Hash::make($validated['Password']); // Only update if not empty
        if (isset($validated['Role'])) $user->Role = $validated['Role'];
        if (isset($validated['Status'])) $user->Status = $validated['Status'];
        
        $user->save();

        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $nama = $user->Nama;
        $user->delete();

        return response()->json(null, 204);
    }
}
