<?php

namespace App\Models\Translations;

use A17\Twill\Models\Model;
use App\Models\Reservation;

class ReservationTranslation extends Model
{
    protected $baseModuleModel = Reservation::class;
}
