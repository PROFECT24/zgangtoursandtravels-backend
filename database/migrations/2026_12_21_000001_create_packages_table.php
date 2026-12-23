<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('packages',function(Blueprint $t){$t->id();$t->string('name');$t->string('slug')->unique();$t->string('destination')->nullable();$t->string('summary',500)->nullable();$t->longText('description')->nullable();$t->string('duration')->nullable();$t->decimal('price',12,2)->nullable();$t->string('cover_image')->nullable();foreach(['highlights','itinerary','inclusions','exclusions','faqs'] as $c)$t->json($c)->nullable();$t->longText('terms')->nullable();$t->string('seo_title')->nullable();$t->string('seo_description',300)->nullable();$t->boolean('published')->default(false)->index();$t->boolean('featured')->default(false)->index();$t->timestamps();}); } public function down():void{Schema::dropIfExists('packages');} };
