<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginBasic extends Controller
{
  /**
   * Halaman Login
   */
  public function index()
  {
    return view('content.authentications.auth-login-basic');
  }

  /**
   * Proses Login
   */
  public function authenticate(Request $request)
  {
    // Validasi
    $request->validate([
      'email'    => 'required|email',
      'password' => 'required'
    ]);

    // Attempt Login
    if (Auth::attempt([
      'email'    => $request->email,
      'password' => $request->password
    ], $request->remember)) {

      $request->session()->regenerate();

      return redirect()->route('dashboard');
    }

    // // role redirect
    // $role = Auth::user()->role;

    // if ($role == 'user') {
    //   return redirect()->route('dashboard.user');
    // }

    // if ($role == 'guru') {
    //   return redirect()->route('dashboard.guru');
    // }

    // if ($role == 'siswa') {
    //   return redirect()->route('dashboard.siswa');
    // }

    // default
    //   return redirect('/');
    // }

    return back()->withErrors([
      'login' => 'Email atau Password salah'
    ])->withInput();
  }

  /**
   * Logout
   */
  public function logout(Request $request)
  {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
  }
}
