<?php

namespace App\Commerce;

use App\Cms\Products;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Ledger
{
    public const NEXT = [
        'Unfulfilled' => ['Packing', 'On hold', 'Cancelled'],
        'On hold' => ['Unfulfilled', 'Cancelled'],
        'Packing' => ['Dispatched', 'On hold', 'Cancelled'],
        'Dispatched' => ['Delivered', 'Return requested'],
        'Delivered' => ['Return requested'],
        'Return requested' => ['Returned', 'Delivered'],
        'Returned' => [], 'Cancelled' => [],
    ];

    public static function log(bool $sample, string $actor, string $subject, string $description): void
    {
        DB::table('shop_events')->insert(compact('sample', 'actor', 'subject', 'description') + ['created_at' => now()]);
    }

    public static function offer(?string $code): ?object
    {
        if (! $code || ! Schema::hasTable('shop_offers')) {
            return null;
        }

        return DB::table('shop_offers')->where(['sample' => false, 'enabled' => true, 'code' => strtoupper(trim($code))])
            ->where('starts', '<=', today()->toDateString())->where('ends', '>=', today()->toDateString())->first();
    }

    public static function adjustOrder(object $order, int $direction): void
    {
        foreach (DB::table('shop_lines')->where('order_id', $order->id)->get() as $line) {
            if ($direction > 0 && ! $line->debited) {
                continue;
            }
            $affected = DB::table('shop_stock')->where(['sample' => $order->sample, 'sku' => $line->sku])
                ->increment('quantity', $direction * $line->qty);
            if ($affected) {
                DB::table('shop_lines')->where('id', $line->id)->update(['debited' => $direction < 0]);
            }
            if ($affected) {
                self::log($order->sample, 'Inventory', $line->sku, sprintf('%+d units · %s', $direction * $line->qty, $order->number));
            }
        }
    }

    public static function capture(array $order, bool $sample = false): void
    {
        if (! Schema::hasTable('shop_orders')) {
            return;
        }
        DB::transaction(function () use ($order, $sample) {
            $receipt = $order['confirmation'];
            if (DB::table('shop_orders')->where('receipt', $receipt)->exists()) {
                return;
            }
            $id = DB::table('shop_orders')->insertGetId([
                'sample' => $sample, 'receipt' => $receipt, 'number' => $order['number'],
                'placed_at' => Carbon::parse($order['placed_at'])->utc(),
                'name' => Str::limit($order['customer_name'], 200, ''),
                'email' => Str::lower(Str::limit($order['email'], 250, '')),
                'address' => implode(', ', array_filter(array_intersect_key($order['shipping_address'], array_flip(['line1', 'line2', 'city', 'postcode', 'country'])))),
                'club' => $order['club_member'] || $order['club_in_cart'],
                'channel' => $sample ? $order['channel'] : 'Online store',
                'status' => $sample ? $order['status'] : 'Unfulfilled',
                'subtotal' => round($order['subtotal'] * 100), 'delivery' => round($order['delivery'] * 100),
                'discount' => round($order['code_discount'] * 100), 'total' => round($order['total'] * 100),
                'code' => $order['offer_code'] ?: null,
            ]);
            foreach ($order['items'] as $item) {
                DB::table('shop_lines')->insert(['order_id' => $id, 'sku' => $item['sku'], 'name' => Str::limit($item['name'] ?? $item['title'] ?? $item['sku'], 240, ''), 'qty' => $item['qty'], 'amount' => round($item['line_total'] * 100)]);
            }
            self::adjustOrder(DB::table('shop_orders')->find($id), -1);
            self::log($sample, 'Checkout', 'Order '.$id, $order['number'].' placed');
        });
    }

    public static function examples(): void
    {
        DB::transaction(function () {
            if (DB::table('shop_orders')->where('sample', true)->exists()) {
                return;
            }
            $items = array_values(Products::basketEntries());
            if (! $items) {
                return;
            }
            $names = ['Ava Reed', 'Sam Green', 'Jess Carter', 'Noah Beck', 'Ben Wells', 'Emma Gray', 'Grace West', 'Alfie Banks', 'Priya Patel', 'Ruby Finch', 'Eli Rose', 'Jo Hall', 'Tom Dale', 'Ali Khan', 'Annie Park', 'Rory Taylor'];
            for ($i = 0; $i < 96; $i++) {
                $person = ($i * 7 + intdiv($i, 3)) % count($names);
                $lines = [];
                for ($j = 0; $j <= ($i % 3); $j++) {
                    $p = $items[($i * 7 + $j * 5) % min(36, count($items))];
                    $qty = 1 + (($i + $j) % 2);
                    $lines[] = $p + ['qty' => $qty, 'line_total' => $qty * $p['price']];
                }
                $subtotal = array_sum(array_column($lines, 'line_total'));
                $status = match (true) {
                    $i < 5 => 'Unfulfilled',$i < 8 => 'Packing',$i === 8 => 'On hold',$i < 16 => 'Dispatched',
                    $i === 17 => 'Return requested',$i % 23 === 0 => 'Cancelled',default => 'Delivered'
                };
                self::capture(['confirmation' => 'sample-'.$i, 'number' => 'YG'.(10482 - $i),
                    'placed_at' => now()->subHours((int) ($i * 7 + sin($i) * 4)),
                    'customer_name' => $names[$person], 'email' => 'gardener'.($person + 1).'@example.com',
                    'shipping_address' => ['line1' => '1 Example Lane', 'city' => ['York', 'Bath', 'Exeter', 'Leeds'][$person % 4], 'country' => 'UK'],
                    'club_member' => $person % 3 === 0, 'club_in_cart' => false, 'channel' => ['Online store', 'Online store', 'Phone', 'Catalogue'][$i % 4],
                    'items' => $lines, 'subtotal' => $subtotal, 'delivery' => 6.99, 'code_discount' => 0, 'offer_code' => null, 'total' => $subtotal + 6.99, 'status' => $status], true);
            }
            foreach ($items as $i => $p) {
                DB::table('shop_stock')->insert(['sample' => true, 'sku' => $p['sku'], 'quantity' => ($i * 31) % 123]);
            }
        });
    }
}
