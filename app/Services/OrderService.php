<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Discount;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function placeOrder(array $data, int $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $totalAmount = 0;
            $itemsToCreate = [];

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["The product {$product->name} does not have enough stock."]
                    ]);
                }

                $totalAmount += $product->price * $item['quantity'];
                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];

                // Deduct stock
                $product->decrement('stock_quantity', $item['quantity']);
            }

            $discountAmount = $this->calculateDiscount($totalAmount, $data);
            $finalAmount = $totalAmount - $discountAmount;

            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'status' => 'pending',
            ]);

            foreach ($itemsToCreate as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            // Queue background processing
            \App\Jobs\ProcessOrder::dispatch($order);

            return $order;
        });
    }

    protected function calculateDiscount(float $totalAmount, array $data)
    {
        // Simple fixed or percentage discount simulation
        if (isset($data['discount_id'])) {
            $discount = Discount::find($data['discount_id']);
            if ($discount) {
                if ($discount->type === 'percentage') {
                    return ($totalAmount * $discount->value) / 100;
                }
                return min($totalAmount, $discount->value);
            }
        }
        return 0;
    }

    public function getUserOrders(int $userId)
    {
        return Order::where('user_id', $userId)->with('items.product')->latest()->paginate(10);
    }
}
