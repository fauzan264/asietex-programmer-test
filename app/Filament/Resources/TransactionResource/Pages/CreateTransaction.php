<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use App\Models\Product;
use App\Models\Transaction;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateTransaction extends CreateRecord
{
    protected static string $resource = TransactionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $lineItems = $data['line_items'] ?? [];
        unset($data['line_items']);

        return DB::transaction(function () use ($data, $lineItems): Transaction {
            $calculatedItems = self::calculateLineItems($lineItems);
            $subtotal = collect($calculatedItems)->sum('total_price');
            $discount = (float) ($data['discount'] ?? 0);

            $transaction = Transaction::query()->create([
                ...$data,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'grand_total' => max($subtotal - $discount, 0),
            ]);

            foreach ($calculatedItems as $item) {
                $transaction->items()->create($item);
                Product::query()->whereKey($item['product_id'])->decrement('stock', $item['quantity']);
            }

            return $transaction;
        });
    }

    public static function calculateLineItems(array $lineItems): array
    {
        if ($lineItems === []) {
            throw ValidationException::withMessages([
                'line_items' => 'At least one product is required.',
            ]);
        }

        $calculatedItems = [];

        foreach ($lineItems as $lineItem) {
            $product = Product::query()->lockForUpdate()->findOrFail($lineItem['product_id']);
            $quantity = (int) $lineItem['quantity'];

            if ($product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'line_items' => "Product {$product->name} has insufficient stock.",
                ]);
            }

            $unitPrice = (float) $product->price;

            $calculatedItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $unitPrice * $quantity,
            ];
        }

        return $calculatedItems;
    }
}
