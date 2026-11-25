<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Toevoegen van ContactId aan Leverancier tabel met foreign key naar Contact (Opdracht 03)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Leverancier', function (Blueprint $table) {
            $table->unsignedSmallInteger('ContactId')->nullable()->after('Mobiel');
            $table->foreign('ContactId')->references('Id')->on('Contact')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('Leverancier', function (Blueprint $table) {
            $table->dropForeign(['ContactId']);
            $table->dropColumn('ContactId');
        });
    }
};
