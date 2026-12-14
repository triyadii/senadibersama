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
        Schema::create('invitation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('ring_left', 4)->default('S');
            $table->string('ring_right', 4)->default('A');
            $table->string('doves_subtitle', 120)->default("Finally tied\nthe knot!");
            $table->string('opening_line_1', 180)->default('With the grace and blessing from Allah SWT');
            $table->string('opening_line_2', 180)->default('We are pleased to invite you to the wedding of');

            $table->string('bride_nickname', 60);
            $table->string('bride_full_name', 160);
            $table->string('bride_parents', 255);
            $table->string('bride_instagram', 80)->nullable();
            $table->string('bride_portrait_path', 255)->nullable();

            $table->string('groom_nickname', 60);
            $table->string('groom_full_name', 160);
            $table->string('groom_parents', 255);
            $table->string('groom_instagram', 80)->nullable();
            $table->string('groom_portrait_path', 255)->nullable();

            $table->string('living_room_image_path', 255)->nullable();

            $table->date('event_date');
            $table->string('event_start_time', 10)->default('16:00');
            $table->string('akad_label', 40)->default('AKAD');
            $table->string('akad_time', 60)->default('16.00 - 17.00 WIB');
            $table->string('reception_label', 40)->default('RECEPTION');
            $table->string('reception_time', 60)->default('19.00 - 21.00 WIB');

            $table->string('venue_name', 160);
            $table->string('venue_address', 255);
            $table->string('venue_maps_url', 500)->nullable();

            $table->text('gift_message');
            $table->json('gifts')->nullable();
            $table->json('gallery')->nullable();

            $table->string('closing_line_1', 120)->default("We'll see you");
            $table->string('closing_line_2', 120)->default('at our wedding!');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_settings');
    }
};
