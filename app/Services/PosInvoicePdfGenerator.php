<?php

namespace App\Services;

class PosInvoicePdfGenerator
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;

    /**
     * Generate a complete A4 PDF-1.4 binary string for a POS Invoice / Pre-Bill.
     * Supports automatic multi-page pagination when items or totals exceed one A4 page.
     *
     * @param  array<string, mixed>  $data
     */
    public static function generate(array $data): string
    {
        $storeName = strtoupper(trim((string) ($data['store_name'] ?? 'ALAT KOPI MALANG')));
        $tagline = trim((string) ($data['tagline'] ?? 'Close to Your Every Brew'));
        $address = trim((string) ($data['address'] ?? 'Ruko Tlogomas Square Kav. 34, Jl. Raya Tlogomas, Lowokwaru, Kota Malang'));
        $phone = trim((string) ($data['phone'] ?? '+6282132095241'));
        $date = trim((string) ($data['date'] ?? now()->format('d M Y, H.i')));
        $cashierName = trim((string) ($data['cashier_name'] ?? 'Kasir Alat Kopi Malang'));
        $customerName = trim((string) ($data['customer_name'] ?? 'Pelanggan Alat Kopi Malang')) ?: 'Pelanggan Alat Kopi Malang';
        $customerPhone = trim((string) ($data['customer_phone'] ?? ''));
        $customerAddress = trim((string) ($data['customer_address'] ?? ''));
        $shippingCourier = trim((string) ($data['shipping_courier'] ?? ''));
        $shippingCost = (float) ($data['shipping_cost'] ?? 0);
        $notes = trim((string) ($data['notes'] ?? ''));
        $subtotal = (float) ($data['subtotal'] ?? 0);
        $discountAmount = (float) ($data['discount_amount'] ?? 0);
        $totalAmount = (float) ($data['total_amount'] ?? 0);
        $bankInfo = trim((string) ($data['bank_info'] ?? ''));
        $qrisInstructions = trim((string) ($data['qris_instructions'] ?? ''));
        $items = is_array($data['items'] ?? null) ? $data['items'] : [];

        $isPaid = str_contains(strtolower($notes), 'no. struk:') || ! empty($data['is_paid']);

        $pages = [];
        $ops = [];
        $marginX = 42.0;
        $contentWidth = self::PAGE_WIDTH - ($marginX * 2); // 511.28
        $rightX = self::PAGE_WIDTH - $marginX; // 553.28

        // Preload unique product images as 96x96 baseline JPEGs
        $imageMap = [];
        $pdfImageNames = [];
        $orderedImages = [];
        $imgIdx = 1;
        foreach ($items as $item) {
            $imgUrl = trim((string) ($item['image'] ?? ''));
            if ($imgUrl === '' || isset($imageMap[$imgUrl])) {
                continue;
            }
            $jpegData = self::loadImageAsJpegData($imgUrl, 96);
            if ($jpegData !== null) {
                $imName = 'Im'.$imgIdx++;
                $imageMap[$imgUrl] = $jpegData;
                $pdfImageNames[$imgUrl] = $imName;
                $orderedImages[] = ['name' => $imName, 'data' => $jpegData];
            }
        }
        $hasAnyImage = ! empty($orderedImages);
        $imgSize = 26.0;
        $imgX = $marginX + 32;

        // Columns X coordinates
        $colDescX = $hasAnyImage ? ($marginX + 66) : ($marginX + 34);
        $descWrapChars = $hasAnyImage ? 38 : 44;
        $subWrapChars = $hasAnyImage ? 42 : 48;
        $colPriceRight = $rightX - 155;
        $colQtyCenter = $rightX - 110;
        $colSubRight = $rightX - 4;

        $drawTableHeader = static function (array &$targetOps, float $topY) use ($marginX, $rightX, $colDescX, $colPriceRight, $colQtyCenter, $colSubRight): float {
            $targetOps[] = self::textCentered($marginX, 28, $topY, 'NO', 'F2', 8.0, [0.294, 0.333, 0.388]);
            $targetOps[] = self::text($colDescX, $topY, 'DESKRIPSI PRODUK & VARIAN', 'F2', 8.0, [0.294, 0.333, 0.388]);
            $targetOps[] = self::textRight($colPriceRight, $topY, 'HARGA', 'F2', 8.0, [0.294, 0.333, 0.388]);
            $targetOps[] = self::textCentered($colQtyCenter - 20, 40, $topY, 'QTY', 'F2', 8.0, [0.294, 0.333, 0.388]);
            $targetOps[] = self::textRight($colSubRight, $topY, 'JUMLAH (IDR)', 'F2', 8.0, [0.294, 0.333, 0.388]);

            $lineY = $topY + 8;
            $targetOps[] = self::line($marginX, $lineY, $rightX, $lineY, [0.820, 0.835, 0.859], 1.3);

            return $lineY;
        };

        $startContinuationPage = static function (bool $withTableHeader) use (&$pages, &$ops, $marginX, $rightX, $storeName, $customerName, $date, $drawTableHeader): float {
            if (! empty($ops)) {
                $pages[] = $ops;
            }
            $ops = [];
            $ops[] = self::rect(0, 0, self::PAGE_WIDTH, self::PAGE_HEIGHT, [1, 1, 1], null);
            $ops[] = self::text($marginX, 46, $storeName.' — LANJUTAN INVOICE', 'F2', 11.0, [0.067, 0.094, 0.153]);
            $ops[] = self::textRight($rightX, 46, $customerName.' | '.$date.' WIB', 'F1', 8.5, [0.420, 0.447, 0.502]);
            $ops[] = self::line($marginX, 56, $rightX, 56, [0.067, 0.094, 0.153], 1.2);

            if ($withTableHeader) {
                return $drawTableHeader($ops, 74.0);
            }

            return 72.0;
        };

        // White page background for page 1
        $ops[] = self::rect(0, 0, self::PAGE_WIDTH, self::PAGE_HEIGHT, [1, 1, 1], null);

        // --- 1. HEADER SECTION ---
        $topY = 42.0;

        // Left: Brand Name, Tagline, Address, Phone
        $ops[] = self::text($marginX, $topY + 16, $storeName, 'F2', 17, [0.067, 0.094, 0.153]);
        $ops[] = self::text($marginX, $topY + 31, $tagline, 'F3', 9.5, [0.294, 0.333, 0.388]);

        $addrLines = self::wrapText($address, 58);
        $addrY = $topY + 46;
        foreach ($addrLines as $aLine) {
            $ops[] = self::text($marginX, $addrY, $aLine, 'F1', 8.5, [0.420, 0.447, 0.502]);
            $addrY += 12;
        }
        $ops[] = self::text($marginX, $addrY, 'Telp/WA: '.$phone, 'F1', 8.5, [0.420, 0.447, 0.502]);

        // Right: Badge "FAKTUR PENJUALAN DIGITAL (A4)"
        $badgeText = 'FAKTUR PENJUALAN DIGITAL (A4)';
        $badgeW = 166.0;
        $badgeH = 18.0;
        $badgeX = $rightX - $badgeW;
        $ops[] = self::rect($badgeX, $topY + 2, $badgeW, $badgeH, [0.925, 0.992, 0.961], [0.655, 0.953, 0.816], 0.8);
        $ops[] = self::textCentered($badgeX, $badgeW, $topY + 14, $badgeText, 'F2', 8.0, [0.024, 0.373, 0.275]);

        // Right: Waktu & Kasir
        $ops[] = self::textRight($rightX, $topY + 34, 'Waktu: '.$date.' WIB', 'F2', 9.5, [0.067, 0.094, 0.153]);
        $ops[] = self::textRight($rightX, $topY + 48, 'Kasir: '.$cashierName, 'F1', 9.0, [0.294, 0.333, 0.388]);

        // Right: Status Pill Badge
        $pillText = $isPaid ? 'LUNAS (PAID)' : 'ESTIMASI (PRE-BILL)';
        $pillW = $isPaid ? 86.0 : 112.0;
        $pillH = 16.0;
        $pillX = $rightX - $pillW;
        if ($isPaid) {
            $ops[] = self::rect($pillX, $topY + 55, $pillW, $pillH, [0.820, 0.980, 0.898], [0.431, 0.906, 0.718], 0.8);
            $ops[] = self::textCentered($pillX, $pillW, $topY + 66, $pillText, 'F2', 8.0, [0.024, 0.373, 0.275]);
        } else {
            $ops[] = self::rect($pillX, $topY + 55, $pillW, $pillH, [0.996, 0.953, 0.780], [0.992, 0.902, 0.541], 0.8);
            $ops[] = self::textCentered($pillX, $pillW, $topY + 66, $pillText, 'F2', 8.0, [0.471, 0.208, 0.059]);
        }

        $headerBottomY = max($addrY + 14, $topY + 82);
        $ops[] = self::line($marginX, $headerBottomY, $rightX, $headerBottomY, [0.067, 0.094, 0.153], 1.8);

        // --- 2. CUSTOMER & DOCUMENT STATUS ---
        $custTopY = $headerBottomY + 18;
        $ops[] = self::text($marginX, $custTopY, 'DITUJUKAN KEPADA:', 'F2', 8.0, [0.612, 0.639, 0.686]);
        $ops[] = self::text($marginX, $custTopY + 15, $customerName, 'F2', 12.5, [0.067, 0.094, 0.153]);

        $custExtraY = $custTopY + 29;
        if ($customerPhone !== '' && $customerPhone !== '-') {
            $ops[] = self::text($marginX, $custExtraY, 'No. WhatsApp: '.$customerPhone, 'F1', 9.0, [0.294, 0.333, 0.388]);
            $custExtraY += 13;
        }
        if ($customerAddress !== '' && $customerAddress !== 'Toko Fisik / POS Kasir') {
            foreach (self::wrapText('Alamat Kirim: '.$customerAddress, 56) as $cl) {
                $ops[] = self::text($marginX, $custExtraY, $cl, 'F1', 8.5, [0.216, 0.255, 0.318]);
                $custExtraY += 12;
            }
        }
        if ($shippingCourier !== '' && $shippingCost > 0) {
            $ops[] = self::text($marginX, $custExtraY, 'Ekspedisi: '.$shippingCourier, 'F1', 8.5, [0.294, 0.333, 0.388]);
            $custExtraY += 12;
        }
        if ($notes !== '') {
            foreach (self::wrapText('Catatan: '.$notes, 60) as $nl) {
                $ops[] = self::text($marginX, $custExtraY, $nl, 'F3', 8.5, [0.420, 0.447, 0.502]);
                $custExtraY += 12;
            }
        }

        // Right Status
        $ops[] = self::textRight($rightX, $custTopY, 'STATUS DOKUMEN:', 'F2', 8.0, [0.612, 0.639, 0.686]);
        $ops[] = self::textRight(
            $rightX,
            $custTopY + 14,
            $isPaid ? 'PEMBAYARAN LUNAS' : 'MENUNGGU PEMBAYARAN',
            'F2',
            9.5,
            $isPaid ? [0.024, 0.373, 0.275] : [0.573, 0.251, 0.055]
        );
        $ops[] = self::textRight($rightX, $custTopY + 27, 'POS Cashier Digital Invoice', 'F1', 8.5, [0.420, 0.447, 0.502]);

        // --- 3. ITEMS TABLE ---
        $tableTopY = max($custExtraY + 12, $custTopY + 46);
        $rowY = $drawTableHeader($ops, $tableTopY);

        $pageBottomLimit = self::PAGE_HEIGHT - 64.0;

        foreach ($items as $idx => $item) {
            $num = (string) ($idx + 1);
            $prodName = trim((string) ($item['product_name'] ?? 'Produk Kopi'));
            $rawVarLabel = trim((string) ($item['variant_label'] ?? ''));
            $varLabel = trim((string) preg_replace('/\s*\(1\s*kg\s*custom[^)]*\)/i', '', $rawVarLabel));
            $varLabel = \App\Support\VariantHelper::formatLabel($varLabel);
            $price = (float) ($item['price'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 1);
            $itemSub = (float) ($item['subtotal'] ?? ($price * $qty));

            $prodLines = self::wrapText($prodName, $descWrapChars);
            $varLines = $varLabel !== '' ? self::wrapText('Varian: '.$varLabel, $subWrapChars) : [];
            $noteLines = (! empty($item['custom_notes']) && ! preg_match('/^Bundling:/i', (string) $item['custom_notes']))
                ? self::wrapText((string) $item['custom_notes'], $subWrapChars + 4)
                : [];

            $estimatedTextH = 14 + (count($prodLines) * 12) + (count($varLines) * 11) + (count($noteLines) * 10);
            $rowH = max($hasAnyImage ? 38 : 30, $estimatedTextH + 4);

            if ($rowY + $rowH > $pageBottomLimit) {
                $rowY = $startContinuationPage(true);
            }

            if ($hasAnyImage) {
                $imgTopY = $rowY + 6;
                $imgUrl = trim((string) ($item['image'] ?? ''));
                $imName = $pdfImageNames[$imgUrl] ?? null;
                if ($imName !== null) {
                    $pdfImgY = self::PAGE_HEIGHT - ($imgTopY + $imgSize);
                    $ops[] = sprintf(
                        'q %.2f 0 0 %.2f %.2f %.2f cm /%s Do Q',
                        $imgSize,
                        $imgSize,
                        $imgX,
                        $pdfImgY,
                        $imName
                    );
                    $ops[] = self::rect($imgX, $imgTopY, $imgSize, $imgSize, null, [0.898, 0.906, 0.922], 0.6);
                } else {
                    $ops[] = self::rect($imgX, $imgTopY, $imgSize, $imgSize, [0.960, 0.965, 0.970], [0.898, 0.906, 0.922], 0.5);
                }
            }

            $descY = $rowY + 14;
            foreach ($prodLines as $pLine) {
                $ops[] = self::text($colDescX, $descY, $pLine, 'F2', 10.0, [0.067, 0.094, 0.153]);
                $descY += 12;
            }
            foreach ($varLines as $vLine) {
                $ops[] = self::text($colDescX, $descY, $vLine, 'F1', 8.5, [0.420, 0.447, 0.502]);
                $descY += 11;
            }
            foreach ($noteLines as $nl) {
                $ops[] = self::text($colDescX, $descY, $nl, 'F1', 7.8, [0.012, 0.412, 0.631]);
                $descY += 10;
            }

            $ops[] = self::textCentered($marginX, 28, $rowY + 14, $num, 'F4', 9.0, [0.420, 0.447, 0.502]);
            $ops[] = self::textRight($colPriceRight, $rowY + 14, 'Rp '.self::formatRp($price), 'F1', 9.5, [0.216, 0.255, 0.318]);
            $ops[] = self::textCentered($colQtyCenter - 20, 40, $rowY + 14, (string) $qty, 'F2', 9.5, [0.067, 0.094, 0.153]);
            $ops[] = self::textRight($colSubRight, $rowY + 14, 'Rp '.self::formatRp($itemSub), 'F2', 9.5, [0.067, 0.094, 0.153]);

            $rowY += $rowH;
            $ops[] = self::line($marginX, $rowY, $rightX, $rowY, [0.898, 0.906, 0.922], 0.7);
        }

        // --- 4. BOTTOM TWO-COLUMN SECTION (PAYMENT / STAMP & TOTALS) ---
        $bankLines = [];
        if ($bankInfo !== '') {
            foreach (self::wrapText('Rekening Bank: '.$bankInfo, 44) as $bl) {
                $bankLines[] = $bl;
            }
        }
        $bankBoxH = ! empty($bankLines) ? (26 + (count($bankLines) * 13) + 14) : 0;
        $stampH = 44.0;
        $leftTotalH = $bankBoxH + $stampH;

        $totalsRows = 1;
        if ($discountAmount > 0) {
            $totalsRows++;
        }
        if ($shippingCost > 0) {
            $totalsRows++;
        }
        $totalsBoxH = 46 + ($totalsRows * 16);

        $neededBottomH = max($leftTotalH, $totalsBoxH) + 68.0;

        if ($rowY + 18 + $neededBottomH > self::PAGE_HEIGHT - 36.0) {
            $bottomTopY = $startContinuationPage(false) + 10.0;
        } else {
            $bottomTopY = $rowY + 18;
        }

        $leftColW = $contentWidth * 0.55; // ~281pt
        $rightColW = $contentWidth * 0.40; // ~204pt
        $rightColX = $rightX - $rightColW;

        $leftCursorY = $bottomTopY;

        if (! empty($bankLines)) {
            $boxH = 26 + (count($bankLines) * 13);
            $ops[] = self::rect($marginX, $leftCursorY, $leftColW, $boxH, [0.976, 0.980, 0.984], [0.898, 0.906, 0.922], 0.8);
            $ops[] = self::text($marginX + 10, $leftCursorY + 15, 'PETUNJUK PEMBAYARAN TRANSFER:', 'F2', 8.5, [0.024, 0.373, 0.275]);
            $bY = $leftCursorY + 29;
            foreach ($bankLines as $bLine) {
                $ops[] = self::text($marginX + 10, $bY, $bLine, 'F1', 8.5, [0.067, 0.094, 0.153]);
                $bY += 13;
            }
            $leftCursorY += $boxH + 14;
        }

        // Official Stamp Box
        $stampW = 148.0;
        $ops[] = self::rect($marginX, $leftCursorY, $stampW, $stampH, [1, 1, 1], [0.122, 0.161, 0.216], 1.4);
        $ops[] = self::textCentered($marginX, $stampW, $leftCursorY + 12, 'ALAT KOPI MALANG', 'F2', 7.0, [0.420, 0.447, 0.502]);
        $ops[] = self::textCentered(
            $marginX,
            $stampW,
            $leftCursorY + 26,
            $isPaid ? '* RESMI (LUNAS) *' : '* RESMI (PRE-BILL) *',
            'F2',
            9.5,
            [0.024, 0.373, 0.275]
        );
        $ops[] = self::textCentered($marginX, $stampW, $leftCursorY + 38, 'MALANG - '.$date, 'F4', 6.8, [0.612, 0.639, 0.686]);

        // Right Totals Box
        $ops[] = self::rect($rightColX, $bottomTopY, $rightColW, $totalsBoxH, [0.976, 0.980, 0.984], [0.898, 0.906, 0.922], 0.8);

        $tY = $bottomTopY + 18;
        $ops[] = self::text($rightColX + 12, $tY, 'Subtotal:', 'F1', 9.5, [0.294, 0.333, 0.388]);
        $ops[] = self::textRight($rightX - 12, $tY, 'Rp '.self::formatRp($subtotal), 'F2', 9.5, [0.067, 0.094, 0.153]);
        $tY += 16;

        if ($discountAmount > 0) {
            $ops[] = self::text($rightColX + 12, $tY, 'Potongan Diskon:', 'F1', 9.5, [0.016, 0.471, 0.341]);
            $ops[] = self::textRight($rightX - 12, $tY, '-Rp '.self::formatRp($discountAmount), 'F2', 9.5, [0.016, 0.471, 0.341]);
            $tY += 16;
        }

        if ($shippingCost > 0) {
            $shipLabel = 'Ongkos Kirim'.($shippingCourier !== '' ? " ({$shippingCourier})" : '').':';
            $ops[] = self::text($rightColX + 12, $tY, self::truncate($shipLabel, 24), 'F1', 9.5, [0.118, 0.251, 0.686]);
            $ops[] = self::textRight($rightX - 12, $tY, 'Rp '.self::formatRp($shippingCost), 'F2', 9.5, [0.118, 0.251, 0.686]);
            $tY += 16;
        }

        $ops[] = self::line($rightColX + 12, $tY - 4, $rightX - 12, $tY - 4, [0.820, 0.835, 0.859], 1.2);
        $ops[] = self::text($rightColX + 12, $tY + 14, 'TOTAL:', 'F2', 10.5, [0.067, 0.094, 0.153]);
        $ops[] = self::textRight($rightX - 12, $tY + 15, 'Rp '.self::formatRp($totalAmount), 'F2', 14.5, [0.067, 0.094, 0.153]);

        // --- 5. FOOTER ---
        $footerY = max($leftCursorY + $stampH + 30, $bottomTopY + $totalsBoxH + 30);
        $ops[] = self::line($marginX, $footerY, $rightX, $footerY, [0.898, 0.906, 0.922], 0.8);
        $footerMsg = 'Terima kasih telah memesan di Alat Kopi Malang! Dokumen ini adalah faktur digital resmi format A4 yang diterbitkan oleh sistem POS Alat Kopi Malang.';
        $ops[] = self::textCentered($marginX, $contentWidth, $footerY + 16, $footerMsg, 'F1', 8.0, [0.612, 0.639, 0.686]);

        $pages[] = $ops;

        $totalPages = count($pages);
        $streams = [];
        foreach ($pages as $pageIndex => $pageOps) {
            if ($totalPages > 1) {
                $pageOps[] = self::textRight(
                    $rightX,
                    self::PAGE_HEIGHT - 22.0,
                    'Halaman '.($pageIndex + 1).' dari '.$totalPages,
                    'F1',
                    8.0,
                    [0.420, 0.447, 0.502]
                );
            }
            $streams[] = implode("\n", $pageOps);
        }

        return self::compilePdfDocument($streams, $orderedImages);
    }

    /**
     * Load a local or relative product image and convert to a square baseline JPEG for PDF XObject embedding.
     *
     * @return array{bytes:string,width:int,height:int}|null
     */
    private static function loadImageAsJpegData(string $imageUrl, int $size = 96): ?array
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $pathOnly = parse_url($imageUrl, PHP_URL_PATH);
        if (! is_string($pathOnly) || $pathOnly === '') {
            return null;
        }

        $relative = ltrim($pathOnly, '/');
        $fullPath = public_path($relative);
        if (! is_file($fullPath) && str_starts_with($relative, 'storage/')) {
            $fullPath = storage_path('app/public/'.substr($relative, strlen('storage/')));
        }
        if (! is_file($fullPath)) {
            return null;
        }

        $raw = @file_get_contents($fullPath);
        if (! is_string($raw) || $raw === '') {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if ($src === false) {
            return null;
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);
        if ($srcW <= 0 || $srcH <= 0) {
            return null;
        }

        $dst = imagecreatetruecolor($size, $size);
        if ($dst === false) {
            return null;
        }

        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        $scale = max($size / $srcW, $size / $srcH);
        $cropW = (int) round($size / $scale);
        $cropH = (int) round($size / $scale);
        $srcX = max(0, (int) floor(($srcW - $cropW) / 2));
        $srcY = max(0, (int) floor(($srcH - $cropH) / 2));

        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $cropW, $cropH);

        ob_start();
        imagejpeg($dst, null, 82);
        $jpegBytes = ob_get_clean();

        if (! is_string($jpegBytes) || $jpegBytes === '') {
            return null;
        }

        return [
            'bytes' => $jpegBytes,
            'width' => $size,
            'height' => $size,
        ];
    }

    private static function formatRp(float $amount): string
    {
        return number_format(round($amount), 0, ',', '.');
    }

    private static function truncate(string $text, int $max): string
    {
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        return mb_substr($text, 0, $max - 3).'...';
    }

    /**
     * @return array<int, string>
     */
    private static function wrapText(string $text, int $maxChars): array
    {
        $clean = preg_replace('/\s+/', ' ', trim($text)) ?: '';
        if ($clean === '') {
            return [];
        }
        $words = explode(' ', $clean);
        $lines = [];
        $current = '';
        foreach ($words as $word) {
            if ($current === '') {
                $current = $word;
            } elseif (mb_strlen($current.' '.$word) <= $maxChars) {
                $current .= ' '.$word;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }
        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private static function escapePdfText(string $text): string
    {
        // Transliterate to ASCII/WinAnsi safe characters
        $clean = str_replace(
            ['•', '★', '—', '–', '“', '”', '‘', '’'],
            ['-', '*', '-', '-', '"', '"', "'", "'"],
            $text
        );
        $clean = preg_replace('/[^\x20-\x7E\xA0-\xFF]/', '', $clean) ?? '';

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }

    private static function estimateTextWidth(string $text, string $font, float $size): float
    {
        if ($font === 'F4') {
            return strlen($text) * $size * 0.60;
        }
        $factor = ($font === 'F2') ? 0.55 : 0.51;
        $width = 0.0;
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];
            if (in_array($ch, ['i', 'l', 'I', '1', '.', ',', ':', ';', '!', '|', ' ', "'", '(', ')'], true)) {
                $width += $size * 0.28;
            } elseif (in_array($ch, ['M', 'W', '@', '%', 'm', 'w'], true)) {
                $width += $size * 0.78;
            } elseif (ctype_upper($ch)) {
                $width += $size * ($factor + 0.09);
            } else {
                $width += $size * $factor;
            }
        }

        return $width;
    }

    /**
     * @param  array{0:float,1:float,2:float}  $rgb
     */
    private static function text(float $x, float $topY, string $text, string $font, float $size, array $rgb): string
    {
        $pdfY = self::PAGE_HEIGHT - $topY;
        $escaped = self::escapePdfText($text);

        return sprintf(
            'BT /%s %.2f Tf %.3f %.3f %.3f rg %.2f %.2f Td (%s) Tj ET',
            $font,
            $size,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $pdfY,
            $escaped
        );
    }

    /**
     * @param  array{0:float,1:float,2:float}  $rgb
     */
    private static function textRight(float $rightX, float $topY, string $text, string $font, float $size, array $rgb): string
    {
        $w = self::estimateTextWidth($text, $font, $size);

        return self::text(max(12.0, $rightX - $w), $topY, $text, $font, $size, $rgb);
    }

    /**
     * @param  array{0:float,1:float,2:float}  $rgb
     */
    private static function textCentered(float $boxX, float $boxW, float $topY, string $text, string $font, float $size, array $rgb): string
    {
        $w = self::estimateTextWidth($text, $font, $size);
        $x = $boxX + max(0.0, ($boxW - $w) / 2.0);

        return self::text($x, $topY, $text, $font, $size, $rgb);
    }

    /**
     * @param  array{0:float,1:float,2:float}|null  $fillRgb
     * @param  array{0:float,1:float,2:float}|null  $strokeRgb
     */
    private static function rect(float $x, float $topY, float $w, float $h, ?array $fillRgb, ?array $strokeRgb, float $lineWidth = 1.0): string
    {
        $pdfY = self::PAGE_HEIGHT - ($topY + $h);
        $cmds = ['q'];
        if ($fillRgb !== null) {
            $cmds[] = sprintf('%.3f %.3f %.3f rg', $fillRgb[0], $fillRgb[1], $fillRgb[2]);
        }
        if ($strokeRgb !== null) {
            $cmds[] = sprintf('%.3f %.3f %.3f RG %.2f w', $strokeRgb[0], $strokeRgb[1], $strokeRgb[2], $lineWidth);
        }
        $op = ($fillRgb !== null && $strokeRgb !== null) ? 'B' : (($fillRgb !== null) ? 'f' : 'S');
        $cmds[] = sprintf('%.2f %.2f %.2f %.2f re %s Q', $x, $pdfY, $w, $h, $op);

        return implode(' ', $cmds);
    }

    /**
     * @param  array{0:float,1:float,2:float}  $rgb
     */
    private static function line(float $x1, float $topY1, float $x2, float $topY2, array $rgb, float $lineWidth = 1.0): string
    {
        $pdfY1 = self::PAGE_HEIGHT - $topY1;
        $pdfY2 = self::PAGE_HEIGHT - $topY2;

        return sprintf(
            'q %.3f %.3f %.3f RG %.2f w %.2f %.2f m %.2f %.2f l S Q',
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $lineWidth,
            $x1,
            $pdfY1,
            $x2,
            $pdfY2
        );
    }

    /**
     * @param  array<int, string>  $streams
     * @param  array<int, array{name:string,data:array{bytes:string,width:int,height:int}}>  $xObjects
     */
    private static function compilePdfDocument(array $streams, array $xObjects = []): string
    {
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = ''; // Placeholder for /Pages
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $objects[5] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>';
        $objects[6] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>';

        $pageRefs = [];
        $nextId = 7;

        $xObjectRefs = [];
        foreach ($xObjects as $imgEntry) {
            $imgId = $nextId++;
            $imgData = $imgEntry['data'];
            $xObjectRefs[] = '/'.$imgEntry['name'].' '.$imgId.' 0 R';
            $objects[$imgId] = sprintf(
                "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n%s\nendstream",
                $imgData['width'],
                $imgData['height'],
                strlen($imgData['bytes']),
                $imgData['bytes']
            );
        }
        $xObjectDict = ! empty($xObjectRefs) ? ' /XObject << '.implode(' ', $xObjectRefs).' >>' : '';

        foreach ($streams as $stream) {
            $pageId = $nextId++;
            $contentId = $nextId++;

            $pageRefs[] = "{$pageId} 0 R";
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R /F4 6 0 R >>%s >> /Contents %d 0 R >>',
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
                $xObjectDict,
                $contentId
            );
            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream";
        }

        $objects[2] = sprintf(
            '<< /Type /Pages /Kids [%s] /Count %d >>',
            implode(' ', $pageRefs),
            count($pageRefs)
        );
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
