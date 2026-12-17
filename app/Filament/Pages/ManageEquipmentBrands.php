<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ManageEquipmentBrands extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::BookmarkSquare;

    protected static string|\UnitEnum|null $navigationGroup = 'Katalog & Toko';

    protected static ?string $navigationLabel = 'Merek / Brand Alat Kopi';

    protected static ?string $title = 'Pengaturan Merek / Brand Alat Kopi';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.manage-equipment-brands';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $brands = [];

    public string $search = '';

    /**
     * @return array<int, array{name: string, slug: string, description?: string, image?: string|null, image_url?: string|null, is_active?: bool}>
     */
    public static function defaultBrandsList(): array
    {
        return [
            ['name' => 'Hario', 'slug' => 'hario', 'description' => 'Peralatan pour over dan kaca tahan panas asal Jepang.', 'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'Timemore', 'slug' => 'timemore', 'description' => 'Grinder manual, timbangan digital, dan ketel seduh presisi.', 'image_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'Fellow', 'slug' => 'fellow', 'description' => 'Ketel elektrik Stagg EKG, grinder, dan aksesori kopi modern.', 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'AeroPress', 'slug' => 'aeropress', 'description' => 'Alat seduh portabel berbasis tekanan udara.', 'image_url' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'Kalita', 'slug' => 'kalita', 'description' => 'Dripper flat-bottom Wave dan perlengkapan filter.', 'image_url' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'Bialetti', 'slug' => 'bialetti', 'description' => 'Moka pot klasik asal Italia.', 'image_url' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'One Two Cups', 'slug' => 'one-two-cups', 'description' => 'Peralatan seduh ekonomis untuk home brewer.', 'image_url' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
            ['name' => 'Alat Kopi Malang', 'slug' => 'alat-kopi-malang', 'description' => 'Produk kurasi & perlengkapan resmi Alat Kopi Malang.', 'image_url' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=800&q=80', 'is_active' => true],
        ];
    }

    /**
     * @return array<int, array{name: string, slug: string, description: string, image: string}>
     */
    public static function getActiveBrands(): array
    {
        return Cache::remember('equipment_brands_active', 3600, function (): array {
            $list = Setting::get('equipment_brands', null);
            if (! is_array($list) || empty($list)) {
                $list = static::defaultBrandsList();
            }

            $defaultsBySlug = collect(static::defaultBrandsList())->keyBy('slug');
            $fallbackImg = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80';

            $brands = [];
            foreach ($list as $item) {
                if (($item['is_active'] ?? true) !== true) {
                    continue;
                }
                $name = trim((string) ($item['name'] ?? ''));
                $slug = trim((string) ($item['slug'] ?? Str::slug($name)));
                if ($name === '') {
                    continue;
                }

                $img = $item['image'] ?? null;
                if (is_array($img)) {
                    $img = reset($img) ?: null;
                }
                if (empty($img)) {
                    $img = $item['image_url'] ?? ($defaultsBySlug[$slug]['image_url'] ?? $fallbackImg);
                }

                $brands[] = [
                    'name' => $name,
                    'slug' => $slug,
                    'description' => trim((string) ($item['description'] ?? '')),
                    'image' => (string) $img,
                ];
            }

            return $brands;
        });
    }

    /**
     * @return array<string, string>
     */
    public static function getBrandOptions(?string $includeCurrent = null): array
    {
        $options = Cache::remember('equipment_brands_options', 3600, function (): array {
            $list = Setting::get('equipment_brands', null);
            if (! is_array($list) || empty($list)) {
                $list = static::defaultBrandsList();
            }

            $opts = [];
            foreach ($list as $item) {
                if (($item['is_active'] ?? true) !== true) {
                    continue;
                }
                $name = trim((string) ($item['name'] ?? ''));
                if ($name !== '') {
                    $opts[$name] = $name;
                }
            }

            return $opts;
        });

        if (! empty($includeCurrent) && ! isset($options[$includeCurrent])) {
            $options[$includeCurrent] = $includeCurrent;
        }

        return $options;
    }

    public function mount(): void
    {
        $brands = Setting::get('equipment_brands', null);
        if (! is_array($brands) || empty($brands)) {
            $brands = static::defaultBrandsList();
        }
        $this->brands = array_values($brands);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredBrandsProperty(): array
    {
        $q = mb_strtolower(trim($this->search));
        $result = [];
        foreach ($this->brands as $idx => $item) {
            $name = (string) ($item['name'] ?? '');
            $slug = (string) ($item['slug'] ?? '');
            if ($q !== '' && ! str_contains(mb_strtolower($name . ' ' . $slug), $q)) {
                continue;
            }
            $item['_index'] = $idx;
            $result[] = $item;
        }

        return $result;
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->createBrandAction(),
        ];
    }

    /**
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    protected function brandFormSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Nama Merek / Brand')
                    ->placeholder('e.g. Hario, Timemore, Fellow')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, callable $set, callable $get) {
                        if (empty($get('slug')) && ! empty($state)) {
                            $set('slug', Str::slug($state));
                        }
                    }),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->alphaDash(),
            ]),
            Textarea::make('description')
                ->label('Deskripsi Singkat (Opsional)')
                ->rows(2),
            TextInput::make('image_url')
                ->label('URL Gambar Brand (Opsional)')
                ->placeholder('https://...')
                ->url(),
            Grid::make(2)->schema([
                FileUpload::make('image')
                    ->label('Upload Foto / Logo Brand (Opsional)')
                    ->disk('public')
                    ->directory('brands')
                    ->image()
                    ->imageEditor()
                    ->maxSize(3072),
                Toggle::make('is_active')
                    ->label('Aktif (Tampil di pilihan produk & slider)')
                    ->default(true),
            ]),
        ];
    }

    public function createBrandAction(): Action
    {
        return Action::make('createBrand')
            ->label('Tambah Merek / Brand Baru')
            ->icon(Heroicon::Plus)
            ->modalHeading('Tambah Merek / Brand Baru')
            ->modalSubmitActionLabel('Simpan Merek')
            ->schema($this->brandFormSchema())
            ->action(function (array $data): void {
                $list = $this->brands;
                $list[] = $data;
                $this->persistBrands($list, 'Merek baru berhasil ditambahkan.');
            });
    }

    public function editBrandAction(): Action
    {
        return Action::make('editBrand')
            ->modalHeading('Edit Merek / Brand')
            ->modalSubmitActionLabel('Simpan Perubahan')
            ->fillForm(function (array $arguments): array {
                $idx = (int) ($arguments['index'] ?? -1);
                $item = $this->brands[$idx] ?? [];

                return [
                    'name' => $item['name'] ?? '',
                    'slug' => $item['slug'] ?? '',
                    'description' => $item['description'] ?? '',
                    'image_url' => $item['image_url'] ?? '',
                    'image' => $item['image'] ?? null,
                    'is_active' => (bool) ($item['is_active'] ?? true),
                ];
            })
            ->schema($this->brandFormSchema())
            ->action(function (array $data, array $arguments): void {
                $idx = (int) ($arguments['index'] ?? -1);
                if (! isset($this->brands[$idx])) {
                    return;
                }
                $list = $this->brands;
                $list[$idx] = $data;
                $this->persistBrands($list, 'Data merek berhasil diperbarui.');
            });
    }

    public function deleteBrandAction(): Action
    {
        return Action::make('deleteBrand')
            ->requiresConfirmation()
            ->modalHeading('Hapus Merek / Brand?')
            ->modalDescription('Merek ini akan dihapus dari daftar pilihan brand produk dan slider Brand Pilihan.')
            ->modalSubmitActionLabel('Ya, Hapus')
            ->color('danger')
            ->action(function (array $arguments): void {
                $idx = (int) ($arguments['index'] ?? -1);
                if (! isset($this->brands[$idx])) {
                    return;
                }
                $list = $this->brands;
                unset($list[$idx]);
                $this->persistBrands(array_values($list), 'Merek berhasil dihapus.');
            });
    }

    public function toggleActive(int $index): void
    {
        if (! isset($this->brands[$index])) {
            return;
        }
        $list = $this->brands;
        $list[$index]['is_active'] = ! ((bool) ($list[$index]['is_active'] ?? true));
        $this->persistBrands($list, 'Status merek diperbarui.');
    }

    public function moveUp(int $index): void
    {
        if ($index <= 0 || ! isset($this->brands[$index])) {
            return;
        }
        $list = $this->brands;
        [$list[$index - 1], $list[$index]] = [$list[$index], $list[$index - 1]];
        $this->persistBrands($list, 'Urutan merek diperbarui.');
    }

    public function moveDown(int $index): void
    {
        if (! isset($this->brands[$index]) || $index >= count($this->brands) - 1) {
            return;
        }
        $list = $this->brands;
        [$list[$index + 1], $list[$index]] = [$list[$index], $list[$index + 1]];
        $this->persistBrands($list, 'Urutan merek diperbarui.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $list
     */
    protected function persistBrands(array $list, string $message): void
    {
        $cleaned = [];
        $seenSlugs = [];

        foreach ($list as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            $slug = Str::slug((string) ($item['slug'] ?? $name));

            if ($name === '' || $slug === '') {
                continue;
            }

            if (in_array($slug, $seenSlugs, true)) {
                $slug .= '-'.(count($seenSlugs) + 1);
            }
            $seenSlugs[] = $slug;

            $img = $item['image'] ?? null;
            if (is_array($img)) {
                $img = reset($img) ?: null;
            }

            $cleaned[] = [
                'name' => $name,
                'slug' => $slug,
                'description' => trim((string) ($item['description'] ?? '')),
                'image' => $img ?: null,
                'image_url' => trim((string) ($item['image_url'] ?? '')),
                'is_active' => (bool) ($item['is_active'] ?? true),
            ];
        }

        Setting::set('equipment_brands', $cleaned);

        Cache::forget('equipment_brands_active');
        Cache::forget('equipment_brands_options');
        Cache::forget('alatkopimalang_settings');
        Cache::forget('inertia_shared_settings');
        Cache::forget('shop_categories_all');
        Cache::forget('home_categories');

        $this->brands = $cleaned;

        Notification::make()
            ->title($message)
            ->body(count($cleaned).' merek alat kopi tersimpan.')
            ->success()
            ->send();
    }
}
