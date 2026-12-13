<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Stylist;
use App\Models\JadwalOperasional;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class BookingController extends Controller {
 public function create(): View {return view('customer.booking',[
  'services'=>Layanan::where('status',1)->orderBy('nama')->get(),
  'stylists'=>Stylist::where('status',1)->orderBy('nama')->get()
 ]);}
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['id_layanan'=>'required|exists:layanan,id_layanan','id_stylist'=>'required|exists:stylist,id_stylist','tanggal'=>'required|date|after_or_equal:today','jam_mulai'=>'required|date_format:H:i','catatan'=>'nullable|string|max:1000']);
  $service=Layanan::where('status',1)->findOrFail($data['id_layanan']);
  Stylist::where('status',1)->findOrFail($data['id_stylist']);
  $day=Carbon::parse($data['tanggal'])->locale('id')->translatedFormat('l');
  $day=ucfirst($day);
  $schedule=JadwalOperasional::where('hari',$day)->where('status',1)->first();
  if(!$schedule) throw ValidationException::withMessages(['tanggal'=>'Salon tutup pada tanggal tersebut.']);
  $start=Carbon::parse($data['tanggal'].' '.$data['jam_mulai']);
  $end=$start->copy()->addMinutes($service->durasi_menit);
  if($data['tanggal']===today()->toDateString() && $start->lte(now())) throw ValidationException::withMessages(['jam_mulai'=>'Pilih waktu yang akan datang.']);
  if($data['jam_mulai']<$schedule->jam_buka || $end->format('H:i:s')>$schedule->jam_tutup) throw ValidationException::withMessages(['jam_mulai'=>'Waktu booking di luar jam operasional.']);
  $overlap=Booking::where('id_stylist',$data['id_stylist'])->whereDate('tanggal',$data['tanggal'])->whereIn('status',['menunggu','dikonfirmasi'])->where('jam_mulai','<',$end->format('H:i:s'))->where('jam_selesai','>',$start->format('H:i:s'))->exists();
  if($overlap) throw ValidationException::withMessages(['jam_mulai'=>'Jadwal stylist sudah terisi pada waktu tersebut.']);
  Booking::create(['id_pengguna'=>auth()->user()->id_pengguna,'id_layanan'=>$service->id_layanan,'id_stylist'=>$data['id_stylist'],'tanggal'=>$data['tanggal'],'jam_mulai'=>$start->format('H:i:s'),'jam_selesai'=>$end->format('H:i:s'),'status'=>'menunggu','catatan'=>$data['catatan']??null]);
  return redirect()->route('customer.booking.history')->with('success','Booking berhasil dibuat dan menunggu konfirmasi admin.');
 }
 public function history(): View {return view('customer.history',['bookings'=>Booking::with(['layanan','stylist'])->where('id_pengguna',auth()->user()->id_pengguna)->latest('tanggal')->latest('jam_mulai')->get()]);}
 public function cancel(Booking $booking): RedirectResponse {
  abort_unless($booking->id_pengguna===auth()->user()->id_pengguna,403);
  if($booking->status!=='menunggu') return back()->withErrors(['booking'=>'Hanya booking berstatus menunggu yang dapat dibatalkan.']);
  $booking->update(['status'=>'dibatalkan']);return back()->with('success','Booking dibatalkan.');
 }
}
