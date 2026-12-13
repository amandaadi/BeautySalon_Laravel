<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('jadwal_operasional',function(Blueprint $t){$t->id('id_jadwal');$t->enum('hari',['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])->unique();$t->time('jam_buka');$t->time('jam_tutup');$t->boolean('status')->default(true);});}public function down():void{Schema::dropIfExists('jadwal_operasional');}};
