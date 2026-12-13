<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;use Illuminate\View\View;use Illuminate\Http\RedirectResponse;
class ProfileController extends Controller {
 public function edit(): View {return view('customer.profile',['user'=>auth()->user()]);}
 public function update(Request $request): RedirectResponse {$data=$request->validate(['nama'=>'required|string|max:100','no_hp'=>'nullable|string|max:20']);auth()->user()->update($data);return back()->with('success','Profil diperbarui.');}
}
