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
        Schema::create('grants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('fio');
            $table->string('faculty');
            $table->string('direction');
            $table->integer('course');
            $table->string('group')->nullable();
            $table->string('phone');
            $table->string('email');
            $table->float('gpa')->nullable();
            $table->integer('absences')->nullable();
            $table->string('lang')->nullable();
            $table->string('lang_certificate')->nullable(); // til sertifikat fayli
            $table->text('works')->nullable();
            $table->json('files')->nullable();
            $table->string('status')->nullable();
            $table->string('grant_type')->nullable();
            $table->integer('grant_score')->nullable();
            $table->enum('registrar_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('admin_status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grants');
    }
};
