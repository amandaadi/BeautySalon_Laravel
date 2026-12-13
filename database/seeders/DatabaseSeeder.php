<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use Illuminate\Support\Facades\DB;use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void {
  DB::table('pengguna')->insertOrIgnore([
   ['nama'=>'Administrator','email'=>'admin@beautysalon.test','no_hp'=>'081234567890','password'=>Hash::make('password123'),'role'=>'admin','status'=>1,'created_at'=>now(),'updated_at'=>now()],
   ['nama'=>'Pemilik Salon','email'=>'pemilik@beautysalon.test','no_hp'=>'081234567891','password'=>Hash::make('password123'),'role'=>'pemilik','status'=>1,'created_at'=>now(),'updated_at'=>now()]
  ]);
  foreach([['Hair Cut','Potong dan penataan rambut.',45,50000],['Creambath','Perawatan rambut dan kulit kepala.',60,75000],['Hair Coloring','Pewarnaan rambut.',120,250000],['Manicure','Perawatan kuku tangan.',45,60000],['Facial','Perawatan wajah.',60,100000]] as $x) DB::table('layanan')->insertOrIgnore(['nama'=>$x[0],'deskripsi'=>$x[1],'durasi_menit'=>$x[2],'harga'=>$x[3],'status'=>1]);
  foreach([['Ayu','081234567801','Hair stylist'],['Nadia','081234567802','Hair coloring'],['Sinta','081234567803','Nail art dan facial']] as $x) DB::table('stylist')->insertOrIgnore(['nama'=>$x[0],'no_hp'=>$x[1],'keahlian'=>$x[2],'status'=>1]);
  foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $i=>$day) DB::table('jadwal_operasional')->insertOrIgnore(['hari'=>$day,'jam_buka'=>$i===6?'10:00':'09:00','jam_tutup'=>$i===6?'16:00':'18:00','status'=>$i===6?0:1]);
 }
}
