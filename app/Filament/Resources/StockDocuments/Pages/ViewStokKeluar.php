<?php

namespace App\Filament\Resources\StockDocuments\Pages;

use App\Filament\Resources\StockDocuments\StokKeluarResource;
use App\Models\StockDocument;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewStokKeluar extends ViewRecord
{
    protected static string $resource = StokKeluarResource::class;

    protected function getHeaderActions(): array
    {
        /** @var StockDocument $record */
        $record = $this->getRecord();

        return [
            Action::make('print')
                ->label('Cetak Bukti (A4)')
                ->icon(Heroicon::Printer)
                ->color('info')
                ->url(route('admin.stock-documents.print', $record))
                ->openUrlInNewTab(),

            Action::make('postNow')
                ->label('Posting Stok Sekarang')
                ->icon(Heroicon::CheckCircle)
                ->color('success')
                ->visible(fn (): bool => $record->status === StockDocument::STATUS_DRAFT)
                ->requiresConfirmation()
                ->modalHeading('Posting Dokumen Stok Keluar?')
                ->modalDescription('Stok produk akan langsung dikurangkan dari inventori sistem.')
                ->action(function () use ($record): void {
                    $record->postStock();
                    Notification::make()
                        ->title('Stok Keluar Berhasil Diposting!')
                        ->body('Stok produk telah dikurangkan.')
                        ->success()
                        ->send();

                    $this->refreshFormData(['status', 'posted_at']);
                }),

            Action::make('cancelNow')
                ->label('Batalkan Dokumen')
                ->icon(Heroicon::XCircle)
                ->color('danger')
                ->visible(fn (): bool => in_array($record->status, [StockDocument::STATUS_DRAFT, StockDocument::STATUS_POSTED], true))
                ->requiresConfirmation()
                ->modalHeading('Batalkan Dokumen Stok Keluar?')
                ->modalDescription('Jika dokumen sudah diposting, pengurangan stok produk akan otomatis ditambahkan kembali.')
                ->action(function () use ($record): void {
                    $record->cancelStock();
                    Notification::make()
                        ->title('Dokumen Dibatalkan')
                        ->body('Stok produk telah dikembalikan.')
                        ->warning()
                        ->send();

                    $this->refreshFormData(['status', 'posted_at']);
                }),

            EditAction::make()
                ->label('Ubah Dokumen')
                ->visible(fn (): bool => $record->status === StockDocument::STATUS_DRAFT),
        ];
    }
}
