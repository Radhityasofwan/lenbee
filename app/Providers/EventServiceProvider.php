<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        \App\Events\AssignmentSubmitted::class => [
            \App\Listeners\EvaluateMissionsOnAssignmentSubmitted::class,
        ],
        \App\Events\AssignmentGraded::class => [
            \App\Listeners\EvaluateMissionsOnAssignmentGraded::class,
        ],
        \App\Events\MaterialRead::class => [
            \App\Listeners\EvaluateMissionsOnMaterialRead::class,
        ],
        \App\Events\ScheduleAttended::class => [
            \App\Listeners\EvaluateMissionsOnScheduleAttended::class,
        ],
        \App\Events\ProgramCompleted::class => [
            \App\Listeners\EvaluateMissionsOnProgramCompleted::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
