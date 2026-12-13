<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Booking extends Model {
 protected $table='booking'; protected $primaryKey='id_booking';
 protected $fillable=['id_pengguna','id_layanan','id_stylist','tanggal','jam_mulai','jam_selesai','status','catatan'];
 protected function casts(): array {return ['tanggal'=>'date'];}
 public function pengguna(): BelongsTo {return $this->belongsTo(User::class,'id_pengguna','id_pengguna');}
 public function layanan(): BelongsTo {return $this->belongsTo(Layanan::class,'id_layanan','id_layanan');}
 public function stylist(): BelongsTo {return $this->belongsTo(Stylist::class,'id_stylist','id_stylist');}
}
