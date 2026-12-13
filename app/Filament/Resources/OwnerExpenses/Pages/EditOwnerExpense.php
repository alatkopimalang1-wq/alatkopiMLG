<?php

namespace App\Filament\Resources\OwnerExpenses\Pages;

use App\Filament\Concerns\RedirectsToPreviousUrl;
use App\Filament\Resources\OwnerExpenses\OwnerExpenseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOwnerExpense extends EditRecord
{
    use RedirectsToPreviousUrl;

    protected static string $resource = OwnerExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
