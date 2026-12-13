<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('stylist',function(Blueprint $t){$t->id('id_stylist');$t->string('nama',100);$t->string('no_hp',20)->nullable();$t->string('keahlian',150)->nullable();$t->boolean('status')->default(true);});}public function down():void{Schema::dropIfExists('stylist');}};
