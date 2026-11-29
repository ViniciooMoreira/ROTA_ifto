<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSchedule extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'day_date',
        'day_label',
        'start_time',
        'end_time',
        'sport',
        'title',
        'speaker',
        'venue_name',
        'room',
        'venue_address',
        'venue_maps_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_date' => 'date',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function mapsUrl(): string
    {
        if (is_string($this->venue_maps_url) && preg_match('#\Ahttps?://#i', $this->venue_maps_url) === 1) {
            return $this->venue_maps_url;
        }

        $query = trim($this->venue_name.', '.$this->venue_address);

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
    }

    public function shortDay(): string
    {
        $prefix = mb_substr($this->day_label, 0, 3);

        return $prefix.' '.$this->day_date->format('d');
    }
}
