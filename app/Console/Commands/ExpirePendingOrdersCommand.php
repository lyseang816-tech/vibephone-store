<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ExpirePendingOrdersCommand extends Command
{
    protected $signature = 'orders:expire-pending
        {--minutes= : Override reservation TTL in minutes (defaults to config/store.php)}';

    protected $description = 'Cancel expired Pending orders and restore reserved product stock';

    public function handle(): int
    {
        $configuredTtl = (int) config('store.reservation_ttl_minutes', 30);
        $optionValue = $this->option('minutes');
        $minutes = max(1, $optionValue !== null && $optionValue !== '' ? (int) $optionValue : $configuredTtl);

        $cutoff = now()->subMinutes($minutes);
        $statusCol = Schema::hasColumn('orders', 'order_status') ? 'order_status' : 'status';

        $expiredCount = 0;

        Order::where($statusCol, 'Pending')
            ->where('created_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(50, function ($orders) use ($statusCol, $minutes, &$expiredCount) {
                foreach ($orders as $order) {
                    DB::transaction(function () use ($order, $statusCol, $minutes, &$expiredCount) {
                        $locked = Order::with('items')
                            ->lockForUpdate()
                            ->find($order->id);

                        if (! $locked || (string) $locked->{$statusCol} !== 'Pending') {
                            return;
                        }

                        foreach ($locked->items as $item) {
                            $product = Product::lockForUpdate()->find($item->product_id);
                            if ($product) {
                                $product->increment('stock', (int) $item->quantity);
                            }
                        }

                        $locked->update([$statusCol => 'Cancelled']);
                        $expiredCount++;

                        Log::info('order.pending.expired', [
                            'order_id'     => $locked->id,
                            'order_number' => $locked->order_number,
                            'ttl_minutes'  => $minutes,
                        ]);
                    });
                }
            });

        $this->info("Expired {$expiredCount} pending order(s) (TTL: {$minutes} min).");

        return self::SUCCESS;
    }
}