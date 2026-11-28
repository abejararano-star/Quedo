<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('User', function (Blueprint $table) {
            $table->string('termsVersion', 40)->nullable();
            $table->string('privacyVersion', 40)->nullable();
            $table->timestamp('legalAcceptedAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('User', function (Blueprint $table) {
            $table->dropColumn(['termsVersion', 'privacyVersion', 'legalAcceptedAt']);
        });
    }
};
