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
        Schema::create('events', function (Blueprint $table) {
  $table->id();
    $table->string('title');
    $table->string('image')->nullable();
    $table->dateTime('start_time');
    $table->dateTime('end_time');
    $table->string('address');
    $table->text('highlights')->nullable();
    $table->string('organizer_name');
    $table->string('organizer_image')->nullable();
    $table->text('category');
    $table->text('about');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
