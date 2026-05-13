<?php

namespace App\Observers;

use App\Models\RoleRequest;
use App\Models\RoleRequestLog;

class RoleRequestObserver
{
    /**
     * Handle the RoleRequest "created" event.
     *
     * @param  \App\Models\RoleRequest  $roleRequest
     * @return void
     */
    public function created(RoleRequest $roleRequest)
    {
        //
    }

    /**
     * Handle the RoleRequest "updated" event.
     *
     * @param  \App\Models\RoleRequest  $roleRequest
     * @return void
     */
    public function updated(RoleRequest $roleRequest)
    {
        if($roleRequest->status === 'approved'){
            $user = $roleRequest->user();
            $user->role = $roleRequest->requested_role;
            $user->save();

            RoleRequestLog::create([
                'role_request_id' => $roleRequest->id,
//                'processed_by' => ,
                'action' => $roleRequest->status,

            ]);
        }
    }

    /**
     * Handle the RoleRequest "deleted" event.
     *
     * @param  \App\Models\RoleRequest  $roleRequest
     * @return void
     */
    public function deleted(RoleRequest $roleRequest)
    {
        //
    }

    /**
     * Handle the RoleRequest "restored" event.
     *
     * @param  \App\Models\RoleRequest  $roleRequest
     * @return void
     */
    public function restored(RoleRequest $roleRequest)
    {
        //
    }

    /**
     * Handle the RoleRequest "force deleted" event.
     *
     * @param  \App\Models\RoleRequest  $roleRequest
     * @return void
     */
    public function forceDeleted(RoleRequest $roleRequest)
    {
        //
    }
}
