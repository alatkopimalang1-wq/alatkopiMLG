<?php

namespace App\Filament\Resources\ProductSerials\Pages;

use App\Filament\Resources\ProductSerials\ProductSerialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductSerial extends CreateRecord
{
    protected static string $resource = ProductSerialResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}
