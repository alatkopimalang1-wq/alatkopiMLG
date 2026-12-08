<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\OrderItem;
use App\Models\ProductSerial;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pesanan & Status')
                    ->icon('heroicon-o-shopping-bag')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('order_number')
                                ->label('Nomor Pesanan')
                                ->disabled()
                                ->required(),
                            Select::make('payment_status')
                                ->label('Status Pembayaran')
                                ->options([
                                    'pending' => 'Menunggu Pembayaran',
                                    'verifying' => 'Menunggu Verifikasi',
                                    'paid' => 'Lunas / Berhasil',
                                    'cancelled' => 'Dibatalkan',
                                ])
                                ->required(),
                            Select::make('status')
                                ->label('Status Pesanan')
                                ->options([
                                    'pending' => 'Menunggu Konfirmasi',
                                    'processing' => 'Diproses Roaster',
                                    'ready_for_pickup' => 'Siap Diambil di Roastery (Pick Up)',
                                    'shipped' => 'Dalam Pengiriman Kurir',
                                    'completed' => 'Selesai (Terkirim / Sudah Diambil)',
                                    'cancelled' => 'Dibatalkan',
                                ])
                                ->required(),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('payment_method')
                                ->label('Metode Pembayaran')
                                ->disabled(),
                            TextInput::make('payment_channel')
                                ->label('Channel / Bank')
                                ->disabled(),
                            TextInput::make('total_amount')
                                ->label('Total Pembayaran (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->disabled(),
                        ]),
                    ]),

                Section::make('Data Pemesan & Pengiriman')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('customer_name')
                                ->label('Nama Lengkap')
                                ->required(),
                            TextInput::make('customer_phone')
                                ->label('Nomor WhatsApp / HP')
                                ->required(),
                        ]),
                        Textarea::make('customer_address')
                            ->label('Alamat Pengiriman Lengkap')
                            ->rows(3)
                            ->required(),
                        Textarea::make('customer_notes')
                            ->label('Catatan Pesanan Pelanggan')
                            ->rows(2),
                    ]),

                Section::make('Ekspedisi & Pengiriman Kurir')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('shipping_courier')
                                ->label('Kurir Ekspedisi')
                                ->disabled(),
                            TextInput::make('shipping_service')
                                ->label('Layanan Pengiriman')
                                ->disabled(),
                            TextInput::make('shipping_etd')
                                ->label('Estimasi Pengiriman')
                                ->disabled(),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('shipping_cost')
                                ->label('Biaya Ongkir (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->disabled(),
                            TextInput::make('total_weight_grams')
                                ->label('Berat Paket (Gram)')
                                ->numeric()
                                ->suffix('g')
                                ->disabled(),
                            TextInput::make('tracking_number')
                                ->label('Nomor Resi Kurir (Airwaybill)')
                                ->placeholder('Contoh: JNE019283921 / JNT829102')
                                ->helperText('Masukkan no resi saat kopi telah diserahkan ke ekspedisi.'),
                        ]),
                    ]),

                Section::make('Bukti Pembayaran (Transfer Proof)')
                    ->icon('heroicon-o-document-check')
                    ->collapsible()
                    ->schema([
                        FileUpload::make('payment_proof')
                            ->label('File Bukti Pembayaran / Struk Transfer')
                            ->disk('public')
                            ->directory('payment-proofs')
                            ->image()
                            ->openable()
                            ->downloadable(),
                    ]),

                Section::make('Daftar Produk yang Dipesan')
                    ->icon('heroicon-o-list-bullet')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->itemLabel(function (array $state): ?string {
                                $v = \App\Support\VariantHelper::formatLabel($state['variant_label'] ?? null);
                                return ($state['product_name'] ?? 'Kopi').(! empty($state['custom_notes']) ? " — [{$state['custom_notes']}]" : ($v ? " ({$v})" : ''));
                            })
                            ->schema([
                                Grid::make(4)->schema([
                                    TextInput::make('product_name')
                                        ->label('Nama Kopi')
                                        ->disabled()
                                        ->columnSpan(2),
                                    TextInput::make('variant_label')
                                        ->label('Kemasan')
                                        ->disabled(),
                                    TextInput::make('grind_option')
                                        ->label('Gilingan')
                                        ->disabled(),
                                ]),
                                Textarea::make('custom_notes')
                                    ->label('Komposisi Biji Kopi & Rasio Blend (C.Y.B.R)')
                                    ->helperText('Racikan rasio dan nama blend kustom yang dipesan pelanggan.')
                                    ->rows(2)
                                    ->disabled()
                                    ->visible(fn ($state) => ! empty($state))
                                    ->columnSpanFull(),
                                Grid::make(3)->schema([
                                    TextInput::make('price')
                                        ->label('Harga Satuan')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->disabled(),
                                    TextInput::make('quantity')
                                        ->label('Jumlah (Qty)')
                                        ->numeric()
                                        ->disabled(),
                                    TextInput::make('subtotal')
                                        ->label('Subtotal Item')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->disabled(),
                                ]),
                                Repeater::make('serials')
                                    ->label(fn (?OrderItem $record) => 'Nomor Seri Garansi' . ($record?->product?->warranty ? " ({$record->product->warranty})" : ''))
                                    ->relationship('serials')
                                    ->visible(fn (?OrderItem $record) => (bool) ($record && $record->product && ! empty($record->product->warranty) && strtolower(trim((string) $record->product->warranty)) !== 'tidak ada'))
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('serial_number')
                                                ->label('Nomor Seri (S/N)')
                                                ->required()
                                                ->unique(ignoreRecord: true)
                                                ->maxLength(100)
                                                ->placeholder('Scan / ketik S/N atau klik Auto')
                                                ->suffixAction(
                                                    Action::make('generateOrderItemSerial')
                                                        ->label('Auto')
                                                        ->icon(Heroicon::Sparkles)
                                                        ->action(function (Set $set) {
                                                            $set('serial_number', ProductSerial::generateUniqueSerial());
                                                        })
                                                )
                                                ->columnSpan(2),
                                            Placeholder::make('warranty_info')
                                                ->label('Masa Berlaku')
                                                ->content(fn (?ProductSerial $record) => $record?->warranty_expires_at
                                                    ? 'Aktif s/d ' . $record->warranty_expires_at->format('d M Y')
                                                    : 'Otomatis aktif saat disimpan'),
                                        ]),
                                    ])
                                    ->addActionLabel('Tambah Nomor Seri Garansi')
                                    ->defaultItems(0)
                                    ->maxItems(fn (?OrderItem $record) => max(1, (int) ($record?->quantity ?? 1)))
                                    ->columns(1)
                                    ->columnSpanFull(),
                            ])
                            ->addable(false)
                            ->deletable(false)
                            ->columns(1),
                    ]),
            ]);
    }
}
