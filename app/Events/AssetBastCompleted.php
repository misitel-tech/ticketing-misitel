<?php

namespace App\Events;

use App\Models\Asset;
use App\Models\AssetBast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssetBastCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public AssetBast $bast,
        public Asset $asset,
    ) {}
}
