<?php

declare(strict_types=1);

namespace App\Models;

use A17\Twill\Models\Behaviors\HasBlocks;
use A17\Twill\Models\Behaviors\HasFiles;
use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasPosition;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasSlug;
use A17\Twill\Models\Behaviors\HasTranslation;
use A17\Twill\Models\Behaviors\Sortable;
use A17\Twill\Models\Model;

class Room extends Model implements Sortable
{
    use HasBlocks, HasFiles, HasMedias, HasPosition, HasRevisions, HasSlug, HasTranslation;

    protected $fillable = [
        'published',
        'title',
        'description',
        'floor',
        'calendar_colour',
        'available',
        'direct_booking_allowed',
        'features',
        'position',
    ];

    public $translatedAttributes = [
        'title',
        'description',
        'features',
    ];

    public $slugAttributes = [
        'title',
    ];

    public $mediasParams = [
        'cover' => [
            'default' => [
                ['name' => 'default', 'ratio' => 16 / 9],
            ],
            'mobile' => [
                ['name' => 'mobile', 'ratio' => 4 / 3],
            ],
        ],
    ];
}
