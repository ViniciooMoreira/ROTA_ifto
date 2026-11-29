<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'campus_address',
        'campus_map_mode',
        'campus_map_image',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function establishments(): HasMany
    {
        return $this->hasMany(Establishment::class);
    }

    public function showsParaisoCampusMap(): bool
    {
        return $this->campus_map_mode === Event::CAMPUS_MAP_PARAISO;
    }

    public function showsCustomCampusMap(): bool
    {
        return $this->campus_map_mode === Event::CAMPUS_MAP_CUSTOM && filled($this->campus_map_image);
    }

    public function campusMapImageUrl(): ?string
    {
        if ($this->showsCustomCampusMap()) {
            return asset($this->campus_map_image);
        }

        if ($this->showsParaisoCampusMap()) {
            return asset('images/mapa-campus-paraiso.jpg');
        }

        return null;
    }
}
