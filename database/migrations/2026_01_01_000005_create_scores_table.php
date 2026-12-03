<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->foreignId('judge_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('suara');
            $table->unsignedTinyInteger('irama');
            $table->unsignedTinyInteger('durasi');
            $table->unsignedTinyInteger('gaya');
            $table->decimal('total', 5, 2);
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['registration_id', 'judge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
