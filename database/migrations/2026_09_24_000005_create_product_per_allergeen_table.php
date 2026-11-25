<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Aanmaken van ProductPerAllergeen koppeltabel
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ProductPerAllergeen', function (Blueprint $table) {
            $table->smallIncrements('Id');
            $table->unsignedSmallInteger('ProductId');
            $table->unsignedSmallInteger('AllergeenId');
            // Systeemvelden
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerkingen', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            // Relaties
            $table->foreign('ProductId')
                ->references('Id')
                ->on('Product')
                ->onDelete('cascade');

            $table->foreign('AllergeenId')
                ->references('Id')
                ->on('Allergeen')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ProductPerAllergeen');
    }
};
