<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyer_products', function (Blueprint $table) {
            $table->string('asin', 10)->nullable()->change();
            $table->text('amazon_url')->nullable()->change();
            $table->string('guide_path')->nullable();
            $table->text('guide_name')->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('buyer_products')->whereNull('asin')->orWhereNull('amazon_url')->orWhereNotNull('guide_path')->exists()) {
            throw new RuntimeException('Resolve missing Amazon fields and preserve any product guides before rolling back.');
        }

        Schema::table('buyer_products', function (Blueprint $table) {
            $table->string('asin', 10)->nullable(false)->change();
            $table->text('amazon_url')->nullable(false)->change();
            $table->dropColumn(['guide_path', 'guide_name']);
        });
    }
};
