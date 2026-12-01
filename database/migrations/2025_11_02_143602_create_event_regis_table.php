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
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade'); // event jadvalidan bog'lanadi
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('you_are')->nullable(); // select option (masalan: Student, Guest, Staff)
            $table->string('status')->nullable(); // nullable status: pending, confirmed, cancelled va hokazo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
