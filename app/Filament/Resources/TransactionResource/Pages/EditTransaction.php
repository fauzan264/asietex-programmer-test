<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use App\Models\Product;
use App\Models\Transaction;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditTransaction extends EditRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->before(fn () => self::restoreStockFromTransaction($this->record)),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['line_items'] = $this->record->items()
            ->get(['product_id', 'quantity', 'unit_price', 'total_price'])
            ->map(fn ($item): array => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price,
            ])
            ->all();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $lineItems = $data['line_items'] ?? [];
        unset($data['line_items']);

        return DB::transaction(function () use ($record, $data, $lineItems): Transaction {
            self::restoreStockFromTransaction($record);
            $record->items()->delete();

            $calculatedItems = CreateTransaction::calculateLineItems($lineItems);
            $subtotal = collect($calculatedItems)->sum('total_price');
            $discount = (float) ($data['discount'] ?? 0);

            $record->update([
                ...$data,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'grand_total' => max($subtotal - $discount, 0),
            ]);

            foreach ($calculatedItems as $item) {
                $record->items()->create($item);
                Product::query()->whereKey($item['product_id'])->decrement('stock', $item['quantity']);
            }

            return $record;
        });
    }

    public static function restoreStockFromTransaction(Transaction $transaction): void
    {
        foreach ($transaction->items as $item) {
            Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
        }
    }
}
