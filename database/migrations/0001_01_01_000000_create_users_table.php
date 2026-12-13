<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('pengguna',function(Blueprint $t){$t->id('id_pengguna');$t->string('nama',100);$t->string('email',150)->unique();$t->string('no_hp',20)->nullable();$t->string('password');$t->enum('role',['pelanggan','admin','pemilik'])->default('pelanggan');$t->boolean('status')->default(true);$t->rememberToken();$t->timestamps();});}public function down():void{Schema::dropIfExists('pengguna');}};
