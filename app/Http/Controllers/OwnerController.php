<?php
namespace App\Http\Controllers;
use App\Models\Booking;use Illuminate\Http\Request;use Illuminate\View\View;
class OwnerController extends Controller {
 public function dashboard(): View {return view('owner.dashboard',['total'=>Booking::count(),'today'=>Booking::whereDate('tanggal',today())->count(),'month'=>Booking::whereMonth('tanggal',now()->month)->whereYear('tanggal',now()->year)->count()]);}
 public function report(Request $request): View {
  $data=$request->validate(['from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from']);
  $from=$data['from']??now()->startOfMonth()->toDateString();$to=$data['to']??today()->toDateString();
  $query=Booking::with(['pengguna','layanan','stylist'])->whereBetween('tanggal',[$from,$to]);
  return view('owner.report',['from'=>$from,'to'=>$to,'bookings'=>(clone $query)->orderBy('tanggal')->get(),'statuses'=>(clone $query)->selectRaw('status,count(*) total')->groupBy('status')->pluck('total','status'),'services'=>(clone $query)->join('layanan','booking.id_layanan','=','layanan.id_layanan')->selectRaw('layanan.nama,count(*) total')->groupBy('layanan.nama')->pluck('total','layanan.nama')]);
 }
}
