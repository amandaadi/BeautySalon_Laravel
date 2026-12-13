<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class AuthController extends Controller {
 public function registerForm(): View {return view('auth.register');}
 public function register(Request $request): RedirectResponse {
  $data=$request->validate(['nama'=>'required|string|max:100','email'=>'required|email|max:150|unique:pengguna,email','no_hp'=>'nullable|string|max:20','password'=>['required','confirmed',Password::min(8)]]);
  $data['role']='pelanggan';$data['status']=1;$user=User::create($data);Auth::login($user);
  return redirect()->route('home')->with('success','Registrasi berhasil.');
 }
 public function loginForm(): View {return view('auth.login');}
 public function login(Request $request): RedirectResponse {
  $credentials=$request->validate(['email'=>'required|email','password'=>'required']);
  $credentials['status']=1;
  if(!Auth::attempt($credentials,$request->boolean('remember'))) return back()->withErrors(['email'=>'Email/password salah atau akun tidak aktif.'])->onlyInput('email');
  $request->session()->regenerate();
  return redirect()->intended(match(auth()->user()->role){'admin'=>route('admin.dashboard'),'pemilik'=>route('owner.dashboard'),default=>route('home')});
 }
 public function logout(Request $request): RedirectResponse {Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('home')->with('success','Anda berhasil logout.');}
}
