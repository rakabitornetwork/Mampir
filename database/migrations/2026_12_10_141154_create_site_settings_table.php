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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('mampir.my.id');
            $table->string('active_mode')->default('chaos');
            $table->boolean('enable_sound_effects')->default(true);
            $table->boolean('registration_enabled')->default(false);

            $table->boolean('gate_enabled')->default(true);
            $table->string('gate_title');
            $table->text('gate_message');
            $table->string('gate_queue_number');
            $table->text('gate_wait_estimate');
            $table->string('gate_bypass_text');

            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('cta_text');
            $table->unsignedInteger('cta_dodge_count')->default(3);
            $table->string('cta_surrender_text');

            $table->json('server_statuses');

            $table->boolean('exit_trap_enabled')->default(true);
            $table->boolean('exit_trap_every_time')->default(false);
            $table->string('exit_trap_headline');
            $table->text('exit_trap_message');
            $table->string('exit_trap_button');

            $table->string('normal_hero_title');
            $table->text('normal_hero_subtitle');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
