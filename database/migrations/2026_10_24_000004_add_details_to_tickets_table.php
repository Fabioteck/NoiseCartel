<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('telefono')->nullable()->after('email');
            $table->text('note')->nullable()->after('telefono');
            $table->string('tipo_tariffa')->nullable()->after('note');
            $table->integer('prezzo_totale')->nullable()->after('tipo_tariffa');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['telefono', 'note', 'tipo_tariffa', 'prezzo_totale']);
        });
    }
};
