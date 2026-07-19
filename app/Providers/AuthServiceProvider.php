<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Tenant::class     => \App\Policies\TenantPolicy::class,
        \App\Models\User::class       => \App\Policies\UserPolicy::class,
        \App\Models\Program::class    => \App\Policies\ProgramPolicy::class,
        \App\Models\Material::class   => \App\Policies\MaterialPolicy::class,
        \App\Models\Assignment::class => \App\Policies\AssignmentPolicy::class,
        \App\Models\Score::class      => \App\Policies\ScorePolicy::class,
        \App\Models\Schedule::class   => \App\Policies\SchedulePolicy::class,
        \App\Models\Certificate::class=> \App\Policies\CertificatePolicy::class,
        \App\Models\Comment::class    => \App\Policies\CommentPolicy::class,
        \App\Models\ActivityLog::class=> \App\Policies\ActivityLogPolicy::class,
        \App\Models\Classroom::class  => \App\Policies\ClassroomPolicy::class, // NEW
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
