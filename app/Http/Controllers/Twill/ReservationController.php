<?php

declare(strict_types=1);

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController as BaseModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\DatePicker;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;
use App\Models\Room;

class ReservationController extends BaseModuleController
{
    protected $moduleName = 'reservations';

    protected function setUpController(): void
    {
        $this->disablePermalink();
    }

    /**
     * Standard Twill create modal.
     */
    public function getCreateForm(): Form
    {
        return Form::make(array_merge([
            Input::make()
                ->name('title')
                ->label('Title')
                ->required(),
        ], $this->reservationFields()));
    }

    /**
     * Standard Twill edit and create form.
     */
    public function getForm(TwillModelContract $model): Form
    {
        $form = parent::getForm($model);

        foreach ($this->reservationFields() as $field) {
            $form->add($field);
        }

        return $form;
    }

    /**
     * Additional index table columns.
     */
    protected function additionalIndexTableColumns(): TableColumns
    {
        $table = parent::additionalIndexTableColumns();

        $table->add(
            Text::make()->field('description')
        );

        $table->add(
            Text::make()->field('starts_at')->title('Starts at')->sortable()
        );

        $table->add(
            Text::make()->field('ends_at')->title('Ends at')->sortable()
        );

        return $table;
    }

    /**
     * Reservation-specific form fields.
     */
    private function reservationFields(): array
    {
        $rooms = Room::orderBy('position')
            ->get()
            ->map(fn (Room $room) => [
                'value' => $room->id,
                'label' => $room->title,
            ])
            ->all();

        return [
            Input::make()
                ->name('title')
                ->required(),

            Input::make()
                ->name('description'),

            Select::make()
                ->name('room_id')
                ->label('Room')
                ->options($rooms)
                ->required(),

            DatePicker::make()
                ->name('starts_at')
                ->label('Starts at')
                ->time24h()
                ->minuteIncrement(15)
                ->required(),

            DatePicker::make()
                ->name('ends_at')
                ->label('Ends at')
                ->time24h()
                ->minuteIncrement(15)
                ->required(),

            DatePicker::make()
                ->name('recurrence_ends_at')
                ->label('Repeat until')
                ->withoutTime(),

            Input::make()
                ->name('timezone')
                ->label('Timezone')
                ->default('Europe/London'),
        ];
    }
}
