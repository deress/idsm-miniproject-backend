<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
  public function index()
  {
    $users = User::latest()->get();
    return new UserResource(true, 'List Data Users', $users);
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max:70',
      'email' => 'required|string|email|max:255|unique:users',
      'password' => 'required|string|min:8',
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $user = User::create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => Hash::make($request->password),
    ]);

    return new UserResource(true, 'User Berhasil Ditambahkan!', $user);
  }

  public function show($id)
  {
    $user = User::find($id);
    if (!$user) {
      // return new UserResource(false, 'User Tidak Ditemukan!', []);
      return response()->json(['message' => 'User tidak ditemukan'], 404);
    }
    return new UserResource(true, 'Detail Data User!', $user);
  }

  public function update(Request $request, $id)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'sometimes|string|max:70',
      'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
      'password' => 'sometimes|string|min:8',
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $user = User::find($id);
    if ($request->has('name')) $user->name = $request->name;
    if ($request->has('email')) $user->email = $request->email;
    if ($request->has('password')) $user->password = Hash::make($request->password);
    $user->save();

    return new UserResource(true, 'Data User Berhasil Diperbarui!', $user);
  }

  public function destroy($id)
  {
    $user = User::find($id);
    if (!$user) {
      return response()->json(['message' => 'User tidak ditemukan'], 404);
    }
    $user->delete();
    return new UserResource(true, 'User Berhasil Dihapus!', null);
  }
}
