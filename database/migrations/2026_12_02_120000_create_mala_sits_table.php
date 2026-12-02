<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mala_sits', function (Blueprint $table) {
            $table->id();
            $table->string('mantra_name');
            $table->date('sat_on')->nullable();
            $table->unsignedInteger('bead_count')->default(0);
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('broken')->default(false);
            $table->string('place_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mala_sits');
    }
};
