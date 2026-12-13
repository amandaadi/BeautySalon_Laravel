<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;use Illuminate\Support\Facades\Hash;use Illuminate\Support\Str;
class UserFactory extends Factory {
 protected static ?string $password=null;
 public function definition():array{return ['nama'=>fake()->name(),'email'=>fake()->unique()->safeEmail(),'no_hp'=>fake()->phoneNumber(),'password'=>static::$password??=Hash::make('password'),'role'=>'pelanggan','status'=>true,'remember_token'=>Str::random(10)];}
}
