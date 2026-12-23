<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_logos', function (Blueprint $table) {
            $this->common($table);
            $table->string('name');
            $table->string('placement');
            $table->string('style');
            $table->string('image')->nullable();
            $table->string('alt')->nullable();
            $table->text('website')->nullable();
        });
        Schema::create('client_stories', function (Blueprint $table) {
            $this->common($table);
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('result')->nullable();
            $table->string('portrait');
            $table->string('alt')->nullable();
            $table->text('quote');
            $table->text('video_url')->nullable();
            $table->string('duration')->nullable();
        });
        Schema::create('journal_posts', function (Blueprint $table) {
            $this->common($table);
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('cover');
            $table->string('alt')->nullable();
            $table->string('author');
            $table->string('role')->nullable();
            $table->string('avatar')->nullable();
            $table->unsignedSmallInteger('minutes')->nullable();
            $table->dateTime('published_at')->index();
            $table->boolean('featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('social_image')->nullable();
        });
        Schema::create('faqs', function (Blueprint $table) {
            $this->common($table);
            $table->string('question');
            $table->text('answer');
        });
    }

    private function common(Blueprint $table): void
    {
        $table->id();
        $table->string('template_key')->nullable()->unique();
        $table->unsignedInteger('sort_order')->default(0);
        $table->boolean('is_active')->default(false);
        $table->index(['is_active', 'sort_order']);
        $table->timestamps();
    }

    public function down(): void
    {
        foreach (['faqs', 'journal_posts', 'client_stories', 'partner_logos'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
