<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::create('products',function(Blueprint $t){$t->id();$t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();$t->string('name',150);$t->text('description')->nullable();$t->decimal('price',10,2);$t->unsignedInteger('stock')->default(0);$t->string('image')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('products');}};
