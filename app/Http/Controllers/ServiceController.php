<?php
namespace App\Http\Controllers;
use App\Models\Layanan;use Illuminate\Http\Request;use Illuminate\View\View;use Illuminate\Http\RedirectResponse;
class ServiceController extends Controller {
 public function index(): View{return view('admin.services.index',['items'=>Layanan::orderByDesc('id_layanan')->get()]);}
 public function create(): View{return view('admin.services.form',['item'=>new Layanan]);}
 public function store(Request $r): RedirectResponse {$d=$r->validate(['nama'=>'required|max:100','deskripsi'=>'nullable|string','durasi_menit'=>'required|integer|min:1','harga'=>'required|numeric|min:0','status'=>'required|boolean']);Layanan::create($d);return redirect()->route('admin.services.index')->with('success','Layanan ditambahkan.');}
 public function edit(Layanan $layanan): View{return view('admin.services.form',['item'=>$layanan]);}
 public function update(Request $r,Layanan $layanan): RedirectResponse {$d=$r->validate(['nama'=>'required|max:100','deskripsi'=>'nullable|string','durasi_menit'=>'required|integer|min:1','harga'=>'required|numeric|min:0','status'=>'required|boolean']);$layanan->update($d);return redirect()->route('admin.services.index')->with('success','Layanan diperbarui.');}
 public function destroy(Layanan $layanan): RedirectResponse {if($layanan->bookings()->exists())return back()->withErrors(['delete'=>'Layanan sudah dipakai booking; nonaktifkan saja.']);$layanan->delete();return back()->with('success','Layanan dihapus.');}
}
