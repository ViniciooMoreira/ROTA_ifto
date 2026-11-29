<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const CAMPUS_MAP_PARAISO = 'paraiso';

    public const CAMPUS_MAP_CUSTOM = 'custom';

    public const CAMPUS_MAP_NONE = 'none';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'city_id',
        'name',
        'city',
        'start_date',
        'end_date',
        'location_address',
        'is_active',
        'campus_map_mode',
        'campus_map_image',
        'banner_image',
    ];

    /**
     * @return array<string, string>
     */
    public static function campusMapOptions(): array
    {
        return [
            self::CAMPUS_MAP_PARAISO => 'Usar mapa do IFTO Campus Paraíso',
            self::CAMPUS_MAP_CUSTOM => 'Enviar outra imagem de mapa',
            self::CAMPUS_MAP_NONE => 'Não exibir mapa do campus',
        ];
    }

    public function showsParaisoCampusMap(): bool
    {
        return ($this->campus_map_mode ?: self::CAMPUS_MAP_PARAISO) === self::CAMPUS_MAP_PARAISO;
    }

    public function showsCustomCampusMap(): bool
    {
        return $this->campus_map_mode === self::CAMPUS_MAP_CUSTOM && filled($this->campus_map_image);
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

    public function bannerImageUrl(): ?string
    {
        return filled($this->banner_image) ? asset($this->banner_image) : null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function cityRecord(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function establishments(): HasMany
    {
        return $this->hasMany(Establishment::class);
    }

    /**
     * @return Builder<Establishment>
     */
    public function guideEstablishmentsQuery(): Builder
    {
        if ($this->city_id !== null) {
            return Establishment::query()->where(function (Builder $query): void {
                $query->where('city_id', $this->city_id)
                    ->orWhere('event_id', $this->id);
            });
        }

        return Establishment::query()->where('event_id', $this->id);
    }

    public function totalEstablishmentsCount(): int
    {
        return $this->guideEstablishmentsQuery()->count();
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(EventSchedule::class)
            ->orderBy('day_date')
            ->orderBy('start_time')
            ->orderBy('id');
    }

    public function notices(): HasMany
    {
        return $this->hasMany(EventNotice::class)
            ->latest('id');
    }

    public function googleMapsUrl(): string
    {
        $address = trim((string) $this->location_address);
        $city = trim((string) $this->city);

        $query = $address;
        if ($city !== '' && stripos($query, $city) === false) {
            $query = $query !== '' ? $query.', '.$city : $city;
        }

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
    }
}
