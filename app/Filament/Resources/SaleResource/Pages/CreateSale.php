<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\Item;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        return DB::transaction(function () use ($data) {
            $item = Item::query()->lockForUpdate()->findOrFail($data['item_id']);

            if ($item->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok barang tidak mencukupi.',
                ]);
            }

            $data['unit_price'] = $item->price;
            $data['total_amount'] = $item->price * $data['quantity'];

            $sale = static::getModel()::create($data);
            $item->decrement('stock', $data['quantity']);

            return $sale;
        });
    }
}
