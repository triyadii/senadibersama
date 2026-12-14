<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invitation_settings', function (Blueprint $table) {
            $table->string('share_image_path', 255)->nullable()->after('whatsapp_template');
            $table->string('share_description', 260)->nullable()->after('share_image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitation_settings', function (Blueprint $table) {
            $table->dropColumn(['share_image_path', 'share_description']);
        });
    }
};
