<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\Unit_tefa;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterBasic extends Controller
{
  /**
   * Halaman Register
   */
  public function index()
  {
    $unitTefa = Unit_tefa::all();

    return view('content.authentications.auth-register-basic', compact('unitTefa'));
  }

  /**
   * Proses Register
   */
  public function store(Request $request)
  {
    // Validasi
    $request->validate([
      'unit_tefa_id' => 'required',
      'name'         => 'required|max:255',
      'email'        => 'required|email|unique:users,email',
      'password'     => 'required|min:6|confirmed',
      'role'         => 'required'
    ]);

    // Simpan user
    User::create([
      'unit_tefa_id' => $request->unit_tefa_id,
      'name'         => $request->name,
      'email'        => $request->email,
      'password'     => Hash::make($request->password),
      'role'         => $request->role
    ]);

    return redirect()->route('login')
      ->with('success', 'Register berhasil, silakan login');
  }
}
