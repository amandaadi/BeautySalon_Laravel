<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Stylist extends Model {
 protected $table='stylist'; protected $primaryKey='id_stylist'; public $timestamps=false;
 protected $fillable=['nama','no_hp','keahlian','status'];
 protected function casts(): array {return ['status'=>'boolean'];}
 public function bookings(): HasMany {return $this->hasMany(Booking::class,'id_stylist','id_stylist');}
}
