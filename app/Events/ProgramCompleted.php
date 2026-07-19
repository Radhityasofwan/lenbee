<?php

namespace App\Events;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProgramCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public User $user, public Program $program) {}
}
