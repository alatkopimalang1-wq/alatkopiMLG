<?php

namespace App\Filament\Resources\OwnerExpenses\Pages;

use App\Filament\Concerns\RedirectsToPreviousUrl;
use App\Filament\Resources\OwnerExpenses\OwnerExpenseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOwnerExpense extends CreateRecord
{
    use RedirectsToPreviousUrl;

    protected static string $resource = OwnerExpenseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = 'out';
        $data['source'] = \App\Models\PosCashFlow::SOURCE_OWNER_ADMIN;
        $data['user_id'] = auth()->id();
        $data['recorded_at'] = $data['recorded_at'] ?? now();

        return $data;
    }
}
