<?php

namespace App\Listeners;

use App\Events\AssetBastCompleted;
use App\Mail\AssetRegisteredMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendAssetRegistrationNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AssetBastCompleted $event): void
    {
        // Send email notification to recipient that their asset is registered
        Mail::to($event->bast->recipient->email)
            ->send(new AssetRegisteredMail($event->bast, $event->asset));

        // Log the asset creation event
        \Log::info('Asset registered successfully', [
            'asset_id' => $event->asset->id,
            'code_ga' => $event->asset->code_ga,
            'recipient_id' => $event->bast->recipient_id,
            'recipient_name' => $event->bast->recipient->name,
            'bast_id' => $event->bast->id,
        ]);
    }
}
