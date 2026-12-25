<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function contact(Blueprint $table): void
    {
        $table->string('name', 150);
        $table->string('email', 254);
        $table->string('phone', 40);
        $table->string('whatsapp', 40)->nullable();
        $table->string('location');
        $table->text('address')->nullable();
        $table->text('notes')->nullable();
    }

    public function up(): void
    {
        Schema::create('buyer_tiers', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('level')->unique();
            $table->string('name')->unique();
            $table->string('description');
            $table->timestamps();
        });
        $level = 1;
        foreach (['Starter' => 'Low-value products', 'Advanced' => 'Mid-range products', 'Elite' => 'High-value products'] as $name => $description) {
            DB::table('buyer_tiers')->insert(['level' => $level++, 'name' => $name, 'description' => $description, 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::create('buyer_leads', function (Blueprint $table) {
            $table->id();
            $this->contact($table);
            $table->index('email');
            $table->string('source', 100);
            $table->timestamp('applied_at')->index();
            $table->string('status')->default('New')->index();
            $table->text('application')->nullable();
            $table->timestamp('archived_at')->nullable()->index();
            $table->timestamps();
        });
        Schema::create('buyer_members', function (Blueprint $table) {
            $table->id();
            $table->string('member_code')->unique();
            $table->foreignId('lead_id')->unique()->constrained('buyer_leads');
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->foreignId('tier_id')->constrained('buyer_tiers');
            $this->contact($table);
            $table->unique('email');
            $table->date('joined_on');
            $table->string('status')->default('Active')->index();
            $table->timestamps();
        });
        Schema::create('buyer_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand');
            $table->string('category');
            $table->string('image')->nullable();
            $table->string('asin', 10)->index();
            $table->string('sku', 100)->unique();
            $table->text('amazon_url');
            $table->unsignedBigInteger('retail_cents');
            $table->unsignedBigInteger('cost_cents');
            $table->unsignedInteger('available');
            $table->string('status')->default('Active');
            $table->timestamps();
        });
        Schema::create('buyer_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('buyer_members');
            $table->foreignId('product_id')->constrained('buyer_products');
            $table->foreignId('tier_id')->constrained('buyer_tiers');
            $table->string('product_name');
            $table->string('sku', 100);
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('retail_cents');
            $table->unsignedBigInteger('cost_cents');
            $table->string('status')->default('Assigned');
            $table->string('tracking')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'tier_id']);
            $table->index(['member_id', 'status']);
        });
        Schema::create('buyer_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('buyer_assignments');
            $table->string('type');
            $table->text('body');
            $table->timestamps();
        });
        Schema::create('buyer_finance_access', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
        });
        DB::table('buyer_finance_access')->insertUsing(['user_id'], DB::table('users')->select('id')->where('is_admin', true));

        Schema::create('buyer_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('buyer_members');
            $table->string('provider');
            $table->text('bank_name')->nullable();
            $table->text('holder')->nullable();
            $table->text('reference')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('buyer_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('member_id')->nullable()->constrained('buyer_members');
            $table->foreignId('lead_id')->nullable()->constrained('buyer_leads');
            $table->foreignId('product_id')->nullable()->constrained('buyer_products');
            $table->string('entity');
            $table->unsignedBigInteger('record_id');
            $table->string('event');
            $table->json('changes');
            $table->text('profile_changes')->nullable();
            $table->timestamp('created_at')->index();
            $table->index(['entity', 'record_id']);
        });
    }

    public function down(): void
    {
        foreach (['activities', 'payment_methods', 'finance_access', 'submissions', 'assignments', 'products', 'members', 'leads', 'tiers'] as $table) {
            Schema::dropIfExists('buyer_'.$table);
        }
    }
};
