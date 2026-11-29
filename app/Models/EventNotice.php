<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventNotice extends Model
{
    public const LEVEL_INFO = 'info';

    public const LEVEL_ALERTA = 'alerta';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'title',
        'message',
        'level',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
