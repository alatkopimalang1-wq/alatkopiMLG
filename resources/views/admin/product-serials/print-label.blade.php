<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Serial Garansi (50mm x 30mm)</title>
    <style>
        @page {
            size: 50mm 30mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            color: #000;
        }

        .no-print {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .no-print-title {
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }

        .no-print-sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 2px;
        }

        .no-print-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111827;
        }

        .btn-active {
            background: #111827;
            color: #fff;
            border-color: #111827;
        }

        .btn-primary {
            background: #15803d;
            color: #fff;
            border-color: #15803d;
        }

        .preview-wrap {
            padding: 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
        }

        .label-card {
            width: 50mm;
            height: 29.5mm;
            background: #fff;
            border: 1px dashed #9ca3af;
            padding: 1.5mm 2mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }

        .label-header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 5pt;
            font-weight: 800;
            letter-spacing: 0.2px;
            text-transform: uppercase;
            border-bottom: 0.4pt solid #000;
            padding-bottom: 0.6mm;
        }

        .label-product {
            width: 100%;
            font-size: 6.5pt;
            font-weight: 700;
            line-height: 1.15;
            max-height: 15pt;
            overflow: hidden;
            word-break: break-word;
            margin-top: 0.5mm;
        }

        .label-barcode {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0.5mm 0;
        }

        .label-barcode.is-code128 svg {
            width: 44mm;
            height: 8.5mm;
            display: block;
        }

        .label-barcode.is-qrcode svg {
            width: 11mm;
            height: 11mm;
            display: block;
        }

        .label-serial {
            font-family: 'Courier New', Courier, monospace;
            font-size: 7pt;
            font-weight: 800;
            letter-spacing: 0.4px;
            line-height: 1;
        }

        .label-footer {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 4.8pt;
            font-weight: 600;
            color: #111;
        }

        @media print {
            html, body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .preview-wrap {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .label-card {
                border: none !important;
                margin: 0 !important;
                width: 50mm !important;
                height: 29.5mm !important;
            }

            .label-card:not(:last-child) {
                page-break-after: always !important;
                break-after: page !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div>
            <div class="no-print-title">Cetak Label Serial Garansi (50mm &times; 30mm)</div>
            <div class="no-print-sub">{{ $serials->count() }} label siap dicetak untuk printer thermal label 50&times;30mm</div>
        </div>
        <div class="no-print-actions">
            @php
                $baseParams = array_filter([
                    'ids' => request('ids'),
                    'serial' => request('serial'),
                ]);
            @endphp
            <a href="{{ route('admin.serials.print-label', array_merge($baseParams, ['type' => 'code128'])) }}"
               class="btn {{ $type === 'code128' ? 'btn-active' : '' }}">
                Barcode (Code 128)
            </a>
            <a href="{{ route('admin.serials.print-label', array_merge($baseParams, ['type' => 'qrcode'])) }}"
               class="btn {{ $type === 'qrcode' ? 'btn-active' : '' }}">
                QR Code (Cek Garansi)
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary">
                Cetak Sekarang (50&times;30mm)
            </button>
        </div>
    </div>

    <div class="preview-wrap">
        @foreach($serials as $serial)
            @php
                $variantText = $serial->variant_label && !preg_match('/^(standard|standar)$/i', trim($serial->variant_label))
                    ? ' (' . $serial->variant_label . ')'
                    : '';
                $warrantyText = $serial->warranty_label && strtolower(trim($serial->warranty_label)) !== 'tidak ada'
                    ? 'GARANSI ' . strtoupper($serial->warranty_label)
                    : 'GARANSI RESMI';
                $checkUrl = url('/cek-garansi?serial=' . urlencode($serial->serial_number));
                $svg = $type === 'qrcode'
                    ? \App\Support\BarcodeCode128::qrSvg($checkUrl)
                    : \App\Support\BarcodeCode128::svg($serial->serial_number);
            @endphp
            <div class="label-card">
                <div class="label-header">
                    <span>ALAT KOPI MALANG</span>
                    <span>{{ $warrantyText }}</span>
                </div>
                <div class="label-product">
                    {{ \Illuminate\Support\Str::limit($serial->product_name . $variantText, 48) }}
                </div>
                <div class="label-barcode {{ $type === 'qrcode' ? 'is-qrcode' : 'is-code128' }}">
                    {!! $svg !!}
                </div>
                <div class="label-serial">{{ $serial->serial_number }}</div>
                <div class="label-footer">
                    <span>{{ $serial->warranty_started_at ? 'Tgl: ' . $serial->warranty_started_at->format('d/m/y') : 'Garansi Toko' }}</span>
                    <span>{{ $serial->warranty_expires_at ? 'Exp: ' . $serial->warranty_expires_at->format('d/m/y') : 'cek-garansi' }}</span>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
