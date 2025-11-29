<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->integer('cost');
            $table->string('name');
            $table->string('race')->nullable();
            $table->string('image');
            $table->text('description')->nullable();
            $table->string('power')->nullable();
            $table->foreignId('rare_id')->constrained('rares')->onDelete('cascade');
            $table->foreignId('bullet_id')->constrained('bullets')->onDelete('cascade');
            $table->boolean('is_multicolor');
            $table->string('illust')->nullable();
            $table->integer('number');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
