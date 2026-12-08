<?php

namespace App\Filament\Resources\ProductSerials\Pages;

use App\Filament\Resources\ProductSerials\ProductSerialResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditProductSerial extends EditRecord
{
    protected static string $resource = ProductSerialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('printLabel')
                ->label('Cetak Label (50x30mm)')
                ->icon(Heroicon::Printer)
                ->color('success')
                ->url(fn () => route('admin.serials.print-label', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
