<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Aanmaken van Contact stamtabel (Opdracht 03)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Contact', function (Blueprint $table) {
            $table->smallIncrements('Id');
            $table->string('Straat', 60);
            $table->unsignedSmallInteger('Huisnummer');
            $table->string('Postcode', 10);
            $table->string('Stad', 60);
            // Systeemvelden
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerkingen', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Contact');
    }
};
