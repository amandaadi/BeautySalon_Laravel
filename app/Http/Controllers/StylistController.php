<?php
namespace App\Http\Controllers;
use App\Models\Stylist;use Illuminate\Http\Request;use Illuminate\View\View;use Illuminate\Http\RedirectResponse;
class StylistController extends Controller {
 public function index(): View{return view('admin.stylists.index',['items'=>Stylist::orderByDesc('id_stylist')->get()]);}
 public function create(): View{return view('admin.stylists.form',['item'=>new Stylist]);}
 public function store(Request $r): RedirectResponse {$d=$r->validate(['nama'=>'required|max:100','no_hp'=>'nullable|max:20','keahlian'=>'nullable|max:150','status'=>'required|boolean']);Stylist::create($d);return redirect()->route('admin.stylists.index')->with('success','Stylist ditambahkan.');}
 public function edit(Stylist $stylist): View{return view('admin.stylists.form',['item'=>$stylist]);}
 public function update(Request $r,Stylist $stylist): RedirectResponse {$d=$r->validate(['nama'=>'required|max:100','no_hp'=>'nullable|max:20','keahlian'=>'nullable|max:150','status'=>'required|boolean']);$stylist->update($d);return redirect()->route('admin.stylists.index')->with('success','Stylist diperbarui.');}
 public function destroy(Stylist $stylist): RedirectResponse {if($stylist->bookings()->exists())return back()->withErrors(['delete'=>'Stylist telah digunakan; nonaktifkan saja.']);$stylist->delete();return back()->with('success','Stylist dihapus.');}
}
