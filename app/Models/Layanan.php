<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Layanan extends Model {
 protected $table='layanan'; protected $primaryKey='id_layanan'; public $timestamps=false;
 protected $fillable=['nama','deskripsi','durasi_menit','harga','status'];
 protected function casts(): array {return ['harga'=>'decimal:2','status'=>'boolean'];}
 public function bookings(): HasMany {return $this->hasMany(Booking::class,'id_layanan','id_layanan');}
}
