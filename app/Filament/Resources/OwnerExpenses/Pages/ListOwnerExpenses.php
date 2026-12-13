<?php

namespace App\Filament\Resources\OwnerExpenses\Pages;

use App\Filament\Resources\OwnerExpenses\OwnerExpenseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOwnerExpenses extends ListRecords
{
    protected static string $resource = OwnerExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Pengeluaran'),
        ];
    }
}
