<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("artist_categories", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("slug")->unique();
            $table->integer("sort_order")->default(0);
            $table->timestamps();
        });

        $defaults = ["Fondatori", "Board Members", "DJ", "Live Performer", "Producer", "Artist"];
        foreach ($defaults as $index => $name) {
            DB::table("artist_categories")->insert([
                "name" => $name,
                "slug" => Str::slug($name),
                "sort_order" => $index + 1,
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }

        Schema::table("artists", function (Blueprint $table) {
            $table->foreignId("artist_category_id")->nullable()->after("role")->constrained("artist_categories")->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table("artists", function (Blueprint $table) {
            $table->dropConstrainedForeignId("artist_category_id");
        });
        Schema::dropIfExists("artist_categories");
    }
};