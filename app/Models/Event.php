<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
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
        'type',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'ticket_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'requires_registration' => 'boolean',
        'is_paid_event' => 'boolean',
        'contact_info' => 'array',
    ];

    /**
     * Get the registrations for the event.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Scope a query to only include published events.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include featured events.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Check if the event is full.
     */
    public function isFull(): bool
    {
        return $this->max_attendees && $this->current_attendees >= $this->max_attendees;
    }

    /**
     * Get the event type (default to 'general' if not set).
     */
    public function getTypeAttribute(): string
    {
        return $this->attributes['type'] ?? 'general';
    }

    /**
     * Get the event location as a formatted string.
     */
    public function getLocationAttribute(): ?string
    {
        if (!$this->venue_name && !$this->city) {
            return null;
        }

        $location = [];
        
        if ($this->venue_name) {
            $location[] = $this->venue_name;
        }
        
        if ($this->city) {
            $location[] = $this->city;
        }
        
        if ($this->state) {
            $location[] = $this->state;
        }
        
        if ($this->country) {
            $location[] = $this->country;
        }

        return implode(', ', $location);
    }

    /**
     * Check if the event is upcoming.
     */
    public function isUpcoming(): bool
    {
        return $this->start_date > now();
    }
}
