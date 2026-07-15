<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->before(function (Product $record): void {
                    if ($record->transactionItems()->exists()) {
                        throw ValidationException::withMessages([
                            'record' => 'Product cannot be deleted because it is already used in transactions.',
                        ]);
                    }
                }),
        ];
    }
}
