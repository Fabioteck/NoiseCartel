<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('manager_name')->nullable()->after('is_active');
            $table->string('manager_email')->nullable()->after('manager_name');
            $table->string('manager_phone')->nullable()->after('manager_email');
            $table->string('manager_whatsapp')->nullable()->after('manager_phone');
            $table->string('manager_instagram')->nullable()->after('manager_whatsapp');
            $table->string('manager_qr_path')->nullable()->after('manager_instagram');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'manager_name',
                'manager_email',
                'manager_phone',
                'manager_whatsapp',
                'manager_instagram',
                'manager_qr_path',
            ]);
        });
    }
};
