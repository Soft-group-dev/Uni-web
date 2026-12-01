<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dormitory_apps', function (Blueprint $table) {
            $table->id();
            
            // user_id
            $table->unsignedBigInteger('user_id');

            // dormitory_id foreignId orqali
            $table->foreignId('dormitory_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('faculty');
            $table->string('course');
            $table->string('phone');
            $table->string('passport_number')->unique();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('message')->nullable();
            $table->timestamps();

            // faqat user_id uchun foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dormitory_apps');
    }
};
