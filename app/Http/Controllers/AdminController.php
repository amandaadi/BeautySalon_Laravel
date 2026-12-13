<?php
namespace App\Http\Controllers;
use App\Models\Booking;use App\Models\User;use Illuminate\Http\Request;use Illuminate\View\View;use Illuminate\Http\RedirectResponse;
class AdminController extends Controller {
 public function dashboard(): View {return view('admin.dashboard',['total'=>Booking::count(),'customers'=>User::where('role','pelanggan')->count(),'services'=>\App\Models\Layanan::count(),'statuses'=>Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status')]);}
 public function bookings(): View {return view('admin.bookings',['bookings'=>Booking::with(['pengguna','layanan','stylist'])->latest('tanggal')->latest('jam_mulai')->get()]);}
 public function updateBooking(Request $request,Booking $booking): RedirectResponse {
  $data=$request->validate(['status'=>'required|in:dikonfirmasi,ditolak,selesai']);
  if(!in_array($booking->status,['menunggu','dikonfirmasi'],true)) return back()->withErrors(['status'=>'Status booking ini tidak dapat diubah.']);
  $booking->update($data);return back()->with('success','Status booking diperbarui.');
 }
 public function customers(): View {return view('admin.customers',['customers'=>User::where('role','pelanggan')->orderBy('nama')->get()]);}
 public function updateCustomer(Request $request,User $user): RedirectResponse {$data=$request->validate(['status'=>'required|boolean']);abort_unless($user->role==='pelanggan',404);$user->update($data);return back()->with('success','Status pelanggan diperbarui.');}
}
