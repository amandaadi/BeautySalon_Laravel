<?php
namespace App\Http\Controllers;
use App\Models\JadwalOperasional;use Illuminate\Http\Request;use Illuminate\View\View;use Illuminate\Http\RedirectResponse;
class ScheduleController extends Controller {
 public function index(): View{return view('admin.schedules.index',['items'=>JadwalOperasional::orderByRaw("FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")->get()]);}
 public function edit(JadwalOperasional $jadwal): View{return view('admin.schedules.form',['item'=>$jadwal]);}
 public function update(Request $r,JadwalOperasional $jadwal): RedirectResponse {$d=$r->validate(['jam_buka'=>'required|date_format:H:i','jam_tutup'=>'required|date_format:H:i|after:jam_buka','status'=>'required|boolean']);$jadwal->update($d);return redirect()->route('admin.schedules.index')->with('success','Jadwal diperbarui.');}
}
