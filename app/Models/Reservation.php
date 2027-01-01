<?php

declare(strict_types=1);

namespace App\Models;

use A17\Twill\Models\Behaviors\HasFiles;
use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasTranslation;
use A17\Twill\Models\Model;

class Reservation extends Model
{
    use HasFiles, HasMedias, HasRevisions, HasTranslation;

    protected $fillable = ['published', 'title', 'description', 'room_id', 'starts_at', 'ends_at',
        'timezone', 'rrule', 'recurrence_ends_at', 'exdates', 'parent_id', 'original_starts_at'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime',
        'recurrence_ends_at' => 'datetime', 'original_starts_at' => 'datetime', 'exdates' => 'array'];

}
