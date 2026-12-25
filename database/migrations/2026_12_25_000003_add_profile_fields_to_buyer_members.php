<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyer_members', function (Blueprint $table) {
            $table->string('profile_photo')->nullable();
            $table->text('profile_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('buyer_members', function (Blueprint $table) {
            $table->dropColumn(['profile_photo', 'profile_url']);
        });
    }
};
