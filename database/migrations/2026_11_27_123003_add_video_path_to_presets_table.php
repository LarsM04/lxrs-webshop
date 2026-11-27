<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Een korte clip die laat zien wat een preset doet, bijvoorbeeld een shake.
     * Staat er een, dan speelt die op de productpagina onder de afbeelding, bij Preview.
     */
    public function up(): void
    {
        Schema::table('presets', function (Blueprint $table) {
            $table->string('video_path')->nullable()->after('afbeelding_passend');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presets', function (Blueprint $table) {
            $table->dropColumn('video_path');
        });
    }
};
