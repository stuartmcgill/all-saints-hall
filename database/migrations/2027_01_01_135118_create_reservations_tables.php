<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            // this will create an id, a "published" column, and soft delete and timestamps columns
            createDefaultTableFields($table);

            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            // First (or only) occurrence, in local wall-clock time
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('timezone', 64)->default('Europe/London');

            // Recurrence: null rrule means a one-off booking
            $table->string('rrule')->nullable(); // e.g. FREQ=WEEKLY;BYDAY=FR
            $table->dateTime('recurrence_ends_at')->nullable(); // null = no end
            $table->json('exdates')->nullable(); // cancelled occurrence starts

            // Set only on a row that replaces one occurrence of a series
            $table->foreignId('parent_id')->nullable()
                ->constrained('reservations')->cascadeOnDelete();
            $table->dateTime('original_starts_at')->nullable();

            $table->index(['room_id', 'starts_at']);
            $table->unique(['parent_id', 'original_starts_at']);

            // add those 2 columns to enable publication timeframe fields (you can use publish_start_date only if you don't need to provide the ability to specify an end date)
            // $table->timestamp('publish_start_date')->nullable();
            // $table->timestamp('publish_end_date')->nullable();
        });

        Schema::create('reservation_translations', function (Blueprint $table) {
            createDefaultTranslationsTableFields($table, 'reservation');
            $table->string('title', 200)->nullable();
            $table->text('description')->nullable();
        });

        Schema::create('reservation_revisions', function (Blueprint $table) {
            createDefaultRevisionsTableFields($table, 'reservation');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservation_revisions');
        Schema::dropIfExists('reservation_translations');
        Schema::dropIfExists('reservations');
    }
};
