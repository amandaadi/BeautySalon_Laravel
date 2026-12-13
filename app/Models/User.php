<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable {
 use HasFactory, Notifiable;
 protected $table='pengguna'; protected $primaryKey='id_pengguna';
 protected $fillable=['nama','email','no_hp','password','role','status'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['password'=>'hashed','status'=>'boolean']; }
 public function bookings(): HasMany { return $this->hasMany(Booking::class,'id_pengguna','id_pengguna'); }
}
