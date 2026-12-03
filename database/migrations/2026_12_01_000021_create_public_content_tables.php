<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('category', 40);
            $table->string('category_label', 100);
            $table->text('description');
            $table->text('url');
            $table->string('badge', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('church_feed_sources', function (Blueprint $table) {
            $table->string('slug', 40)->primary();
            $table->string('name', 200);
            $table->string('location', 120);
            $table->string('feed_type', 120);
            $table->text('feed_url')->nullable();
            $table->text('alternative_note')->nullable();
            $table->text('website_url');
            $table->string('badge', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('church_feed_items', function (Blueprint $table) {
            $table->id();
            $table->string('church_slug', 40);
            $table->string('title', 255);
            $table->string('series', 160)->nullable();
            $table->string('speaker', 160)->nullable();
            $table->string('published_label', 80)->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('summary')->nullable();
            $table->string('duration', 40)->nullable();
            $table->text('audio_or_media_url')->nullable();
            $table->timestamps();

            $table->foreign('church_slug')
                ->references('slug')
                ->on('church_feed_sources')
                ->cascadeOnDelete();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('partner_source', 120);
            $table->text('description');
            $table->timestamp('event_date');
            $table->string('time_range_label', 80)->nullable();
            $table->string('location_label', 160)->nullable();
            $table->boolean('is_mandatory_for_students')->default(false);
            $table->text('external_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('event_rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 50)->nullable();
            $table->string('notes', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_rsvps');
        Schema::dropIfExists('events');
        Schema::dropIfExists('church_feed_items');
        Schema::dropIfExists('church_feed_sources');
        Schema::dropIfExists('resources');
    }
};
