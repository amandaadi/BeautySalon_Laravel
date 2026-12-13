<?php
namespace App\Http\Controllers;
use App\Models\Layanan;
use Illuminate\View\View;
class HomeController extends Controller {
 public function index(): View {return view('home',['services'=>Layanan::where('status',1)->latest('id_layanan')->take(6)->get()]);}
 public function services(): View {return view('services',['services'=>Layanan::where('status',1)->orderBy('nama')->get()]);}
}
