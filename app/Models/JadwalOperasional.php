<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JadwalOperasional extends Model {
 protected $table='jadwal_operasional'; protected $primaryKey='id_jadwal'; public $timestamps=false;
 protected $fillable=['hari','jam_buka','jam_tutup','status'];
 protected function casts(): array {return ['status'=>'boolean'];}
}
