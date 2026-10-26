<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('accetta_stripe')->default(true)->after('prenotazioni_attive');
            $table->boolean('accetta_paypal')->default(true)->after('accetta_stripe');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['accetta_stripe', 'accetta_paypal']);
        });
    }
};
