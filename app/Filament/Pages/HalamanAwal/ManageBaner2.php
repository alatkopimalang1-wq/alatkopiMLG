<?php

namespace App\Filament\Pages\HalamanAwal;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Cache;

class ManageBaner2 extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static string|\UnitEnum|null $navigationGroup = 'Halaman Awal';

    protected static ?string $navigationLabel = 'Baner 2';

    protected static ?string $title = 'Pengaturan Baner 2';

    protected static ?int $navigationSort = 7;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $img = $settings['home_baner_2_image'] ?? null;
        if (! empty($img) && is_string($img) && ! str_starts_with($img, 'http')) {
            $img = ltrim(str_replace('/storage/', '', $img), '/');
        } else {
            $img = null;
        }

        $this->form->fill([
            'home_baner_2_enable' => (bool) ($settings['home_baner_2_enable'] ?? true),
            'home_baner_2_image' => $img ? [$img => $img] : null,
            'home_baner_2_title' => $settings['home_baner_2_title'] ?? '',
            'home_baner_2_href' => $settings['home_baner_2_href'] ?? '',
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions())
                            ->key('form-actions'),
                    ]),
            ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengaturan Baner 2 (Di Bawah Alat Kopi Malang Reels)')
                    ->description('Atur visibilitas, gambar, judul, dan tautan untuk Baner 2 yang tampil tepat di bawah bagian Alat Kopi Malang Reels pada halaman beranda.')
                    ->schema([
                        Toggle::make('home_baner_2_enable')
                            ->label('Tampilkan Baner 2 di Beranda')
                            ->helperText('Aktifkan untuk menampilkan baner di halaman beranda, atau matikan untuk menyembunyikannya sementara.')
                            ->default(true)
                            ->inline(false),

                        FileUpload::make('home_baner_2_image')
                            ->label('Upload Gambar Baner 2')
                            ->disk('public')
                            ->directory('banners')
                            ->image()
                            ->maxSize(4096)
                            ->openable()
                            ->downloadable()
                            ->helperText('Format JPG, PNG, atau WEBP. Disarankan rasio landscape 21:9 (misalnya 1600×685 px).'),

                        Grid::make(2)->schema([
                            TextInput::make('home_baner_2_title')
                                ->label('Judul Baner 2')
                                ->placeholder('Misal: Promo Spesial Alat Kopi')
                                ->helperText('Digunakan sebagai teks alt gambar / keterangan aksesibilitas.'),

                            TextInput::make('home_baner_2_href')
                                ->label('Link Tujuan Baner (URL)')
                                ->placeholder('Misal: /shop atau https://...')
                                ->helperText('Isi rute internal (/shop, /flash-sale, dll) atau URL lengkap (https://...). Kosongkan jika tanpa link.'),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $imagePath = $data['home_baner_2_image'] ?? null;
        if (is_array($imagePath)) {
            $imagePath = ! empty($imagePath) ? array_values($imagePath)[0] : null;
        }
        if (! empty($imagePath) && is_string($imagePath) && ! str_starts_with($imagePath, 'http') && ! str_starts_with($imagePath, '/')) {
            $imagePath = '/storage/' . ltrim($imagePath, '/');
        }

        Setting::set('home_baner_2_enable', (bool) ($data['home_baner_2_enable'] ?? true));
        Setting::set('home_baner_2_image', $imagePath ?: null);
        Setting::set('home_baner_2_title', trim((string) ($data['home_baner_2_title'] ?? '')));
        Setting::set('home_baner_2_href', trim((string) ($data['home_baner_2_href'] ?? '')));

        Cache::forget('alatkopimalang_settings');
        Cache::forget('inertia_shared_settings');

        Notification::make()
            ->title('Baner 2 Berhasil Disimpan!')
            ->body('Pengaturan Baner 2 pada halaman beranda telah diperbarui.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan Baner 2')
                ->submit('save'),
        ];
    }
}
