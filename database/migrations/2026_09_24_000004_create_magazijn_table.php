<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Aanmaken van Magazijn koppeltabel
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Magazijn', function (Blueprint $table) {
            $table->smallIncrements('Id');
            $table->unsignedSmallInteger('ProductId');
            $table->decimal('VerpakkingsEenheid', 4, 1);
            $table->unsignedInteger('AantalAanwezig')->nullable();
            // Systeemvelden
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerkingen', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();

            // Relatie naar Product
            $table->foreign('ProductId')
                ->references('Id')
                ->on('Product')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Magazijn');
    }
};
