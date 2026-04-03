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
        Schema::table('events', function (Blueprint $table) {
            $table->string('title')->after('id');
            $table->string('slug')->unique()->after('title');
            $table->text('description')->nullable()->after('slug');
            $table->text('short_description')->nullable()->after('description');
            $table->string('featured_image')->nullable()->after('short_description');
            $table->json('gallery_images')->nullable()->after('featured_image');
            $table->datetime('start_date')->nullable()->after('gallery_images');
            $table->datetime('end_date')->nullable()->after('start_date');
            $table->string('venue_name')->nullable()->after('end_date');
            $table->text('venue_address')->nullable()->after('venue_name');
            $table->string('city')->nullable()->after('venue_address');
            $table->string('state')->nullable()->after('city');
            $table->string('country')->nullable()->after('state');
            $table->decimal('latitude', 10, 8)->nullable()->after('country');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->decimal('ticket_price', 10, 2)->nullable()->after('longitude');
            $table->integer('max_attendees')->nullable()->after('ticket_price');
            $table->integer('current_attendees')->default(0)->after('max_attendees');
            $table->string('status', 20)->default('draft')->after('current_attendees');
            $table->boolean('is_featured')->default(false)->after('status');
            $table->boolean('requires_registration')->default(false)->after('is_featured');
            $table->boolean('is_paid_event')->default(false)->after('requires_registration');
            $table->text('registration_instructions')->nullable()->after('is_paid_event');
            $table->text('event_agenda')->nullable()->after('registration_instructions');
            $table->json('contact_info')->nullable()->after('event_agenda');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'slug',
                'description',
                'short_description',
                'featured_image',
                'gallery_images',
                'start_date',
                'end_date',
                'venue_name',
                'venue_address',
                'city',
                'state',
                'country',
                'latitude',
                'longitude',
                'ticket_price',
                'max_attendees',
                'current_attendees',
                'status',
                'is_featured',
                'requires_registration',
                'is_paid_event',
                'registration_instructions',
                'event_agenda',
                'contact_info',
            ]);
        });
    }
};