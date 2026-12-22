<?php

namespace App\Jobs;

use App\Models\Purchase;
use App\Services\MetaConversionApiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendMetaPurchaseEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $purchaseId,
        public array $context = []
    ) {
    }

    public function handle(MetaConversionApiService $metaConversionApi): void
    {
        $purchase = Purchase::find($this->purchaseId);
        if (!$purchase) {
            return;
        }

        $metaConversionApi->sendPurchase($purchase, $this->context);
    }
}
