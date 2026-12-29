<?php

namespace App\Listeners;

use App\Events\UserDeleting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\DeletionAudit;
use Illuminate\Support\Facades\Auth;

class RecordUserDeletionAudit
{
    /**
     * Handle the event.
     */
    public function handle(UserDeleting $event): void
    {
        $user = $event->user;

        DeletionAudit::create([
            'original_id' => $user->id,
            'type' => 'user',
            'roles' => $user->roles()->pluck('name')->all(),
            'name' => $user->name,
            'email' => $user->email,
            'deleted_by' => Auth::id(),
            'deleted_at' => now(),
        ]);
    }
}
