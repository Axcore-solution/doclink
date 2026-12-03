<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per trial reminder already sent (kind: 3d | ended), so the daily command never emails twice.
        Schema::create('trial_reminders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->index();
            $table->string('kind', 12);
            $table->timestamp('sent_at')->nullable();
            $table->unique(['organization_id', 'kind']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trial_reminders');
    }
};
