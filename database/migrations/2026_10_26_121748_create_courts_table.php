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
        Schema::create('courts', function (Blueprint $table) {
        $table->id();
        // Name of the court, e.g. "Court 1"
        $table->string('name');
        // basketball, badminton, volleyball, tennis
        $table->string('sport');
        // Longer text about the court
        $table->text('description');
        // available, maintenance or closed
        $table->string('status');
        // The admin who manages the court
        $table->foreignId('user_id')->constrained();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};
