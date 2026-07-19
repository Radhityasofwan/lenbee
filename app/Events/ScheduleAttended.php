<?php

namespace App\Events;

use App\Models\Attendance;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;

/**
 * Event: dipicu ketika siswa melakukan booking/kehadiran pada sebuah schedule.
 * Listener tipikal: App\Listeners\Mission\OnScheduleAttended
 */
class ScheduleAttended
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Data kehadiran yang relevan untuk listener.
     */
    public Attendance $attendance;

    /**
     * @param  Attendance  $attendance  Instance kehadiran yang baru dibuat/diubah.
     */
    public function __construct(Attendance $attendance)
    {
        $this->attendance = $attendance;
    }
}
