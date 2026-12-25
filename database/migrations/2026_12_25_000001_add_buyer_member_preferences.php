<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyer_members', function (Blueprint $table) {
            $table->string('preferred_contact', 30)->nullable();
            $table->string('contact_hours', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('country', 100)->nullable();
            $table->text('delivery_instructions')->nullable();
            $table->text('product_interests')->nullable();
            $table->text('product_exclusions')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('buyer_members', function (Blueprint $table) {
            $table->dropColumn(['preferred_contact', 'contact_hours', 'postal_code', 'country', 'delivery_instructions', 'product_interests', 'product_exclusions']);
        });
    }
};
