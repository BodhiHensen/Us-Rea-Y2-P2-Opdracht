<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Aanmaken van Product stamtabel
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Product', function (Blueprint $table) {
            $table->smallIncrements('Id');
            $table->string('Naam', 50);
            $table->string('Barcode', 20);
            // Systeemvelden
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerkingen', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Product');
    }
};
