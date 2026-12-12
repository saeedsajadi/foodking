<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 40)->default('Food King');
            $table->string('tagline', 120)->default('Pure. Premium. Perfect.');
            $table->string('logo_alt', 160)->default('Food King crest');
            $table->string('contact_email', 190)->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->string('contact_phone_href', 60)->nullable();
            $table->string('contact_hours', 120)->nullable();
            $table->string('header_cta_label', 60)->nullable();
            $table->string('header_cta_href', 2048)->nullable();
            $table->string('seo_title', 190)->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->json('seo_keywords')->nullable();
            $table->string('og_title', 190)->nullable();
            $table->string('og_description', 320)->nullable();
            $table->string('timezone', 64)->default('Asia/Tehran');
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('mediable');
            $table->string('collection', 40);
            $table->string('disk', 40)->default('public');
            $table->string('path', 2048);
            $table->string('filename', 255)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('dominant_color', 7)->nullable();
            $table->string('alt', 160)->nullable();
            $table->json('conversions')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['mediable_type', 'mediable_id', 'collection'], 'media_owner_collection_index');
        });

        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('autoplay_seconds')->default(5);
            $table->string('scroll_label', 40)->default('Scroll');
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('alt', 160);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('marquee_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('speed_seconds')->default(45);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('marquee_items', function (Blueprint $table) {
            $table->id();
            $table->string('label', 80);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('story_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80)->nullable();
            $table->string('heading', 120)->nullable();
            $table->string('heading_accent', 120)->nullable();
            $table->text('body_primary')->nullable();
            $table->text('body_secondary')->nullable();
            $table->text('quote')->nullable();
            $table->string('badge_title', 60)->nullable();
            $table->string('badge_subtitle', 80)->nullable();
            $table->string('image_alt', 160)->nullable();
            $table->timestamps();
        });

        Schema::create('journey_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80)->nullable();
            $table->string('heading', 120)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('journey_steps', function (Blueprint $table) {
            $table->id();
            $table->string('number', 8)->default('01');
            $table->string('title', 120);
            $table->text('body')->nullable();
            $table->string('image_alt', 160)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('catalog_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80)->nullable();
            $table->string('heading', 120)->nullable();
            $table->string('heading_accent', 120)->nullable();
            $table->text('body')->nullable();
            $table->string('featured_filter_label', 40)->default('Featured');
            $table->string('all_filter_label', 40)->default('All Products');
            $table->string('product_cta_label', 40)->default('Enquire');
            $table->string('empty_state_text', 190)->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 80)->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->text('description');
            $table->text('long_description')->nullable();
            $table->string('origin', 80)->nullable();
            $table->string('packaging', 80)->nullable();
            $table->string('moq', 80)->nullable();
            $table->string('info', 80)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('image_alt', 160)->nullable();
            $table->string('hover_image_alt', 160)->nullable();
            $table->string('meta_title', 190)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('qr_path', 255)->nullable()->unique();
            $table->timestamps();

            $table->index(['status', 'sort_order']);
            $table->index(['category_id', 'status', 'sort_order']);
            $table->index(['is_featured', 'status']);
        });

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path', 255)->unique();
            $table->string('to_path', 2048);
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->timestamps();
        });

        Schema::create('wholesale_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80)->nullable();
            $table->string('heading', 120)->nullable();
            $table->string('heading_accent', 120)->nullable();
            $table->text('body')->nullable();
            $table->string('submit_label', 60)->default('Request a Quotation');
            $table->string('success_title', 120)->default('Thank you');
            $table->text('success_body')->nullable();
            $table->string('reset_label', 60)->default('Send another enquiry');
            $table->string('mixed_option_label', 80)->default('Mixed / Not sure yet');
            $table->json('form_copy')->nullable();
            $table->timestamps();
        });

        Schema::create('trade_terms', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60);
            $table->string('value', 160);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('navigation_links', function (Blueprint $table) {
            $table->id();
            $table->string('location', 10)->default('header');
            $table->string('label', 60);
            $table->string('href', 2048);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->timestamps();
        });

        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();
            $table->text('about')->nullable();
            $table->string('explore_heading', 60)->default('Explore');
            $table->string('contact_heading', 60)->default('Get in Touch');
            $table->string('copyright_text', 190)->default('© {year} Food King. All rights reserved.');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();
            $table->string('full_name', 120);
            $table->string('company', 160);
            $table->string('email', 190);
            $table->string('destination_country', 80)->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_interest', 80);
            $table->string('product_name', 120)->nullable();
            $table->string('estimated_volume', 80)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source', 20)->default('web');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('spam_reason', 80)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('email');
            $table->index('assigned_to');
            $table->index('read_at');
        });

        Schema::create('inquiry_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_message_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 40);
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('description', 255)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index(['auditable_type', 'auditable_id']);
            $table->index(['event', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('inquiry_notes');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('footer_settings');
        Schema::dropIfExists('navigation_links');
        Schema::dropIfExists('trade_terms');
        Schema::dropIfExists('wholesale_settings');
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('catalog_settings');
        Schema::dropIfExists('journey_steps');
        Schema::dropIfExists('journey_settings');
        Schema::dropIfExists('story_sections');
        Schema::dropIfExists('marquee_items');
        Schema::dropIfExists('marquee_settings');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('hero_settings');
        Schema::dropIfExists('media');
        Schema::dropIfExists('site_settings');
    }
};
