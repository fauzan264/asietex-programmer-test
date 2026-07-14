<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\Item;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditSale extends EditRecord
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->before(function (): void {
                    DB::transaction(function (): void {
                        $this->record->item()->increment('stock', $this->record->quantity);
                    });
                }),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $oldItem = Item::query()->lockForUpdate()->findOrFail($record->item_id);
            $oldItem->increment('stock', $record->quantity);

            $item = Item::query()->lockForUpdate()->findOrFail($data['item_id']);

            if ($item->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok barang tidak mencukupi.',
                ]);
            }

            $data['unit_price'] = $item->price;
            $data['total_amount'] = $item->price * $data['quantity'];

            $record->update($data);
            $item->decrement('stock', $data['quantity']);

            return $record;
        });
    }
}
