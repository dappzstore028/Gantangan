<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bird_class_id')->constrained()->restrictOnDelete();
            $table->string('bird_name');
            $table->string('status')->default('pending');
            $table->unsignedSmallInteger('gantangan_number')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'gantangan_number']);
            $table->unique(['event_id', 'user_id', 'bird_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
