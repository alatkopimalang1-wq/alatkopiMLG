<?php

namespace App\Http\Controllers;

use App\Models\ProductSerial;
use App\Models\WarrantyClaim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WarrantyCheckController extends Controller
{
    public function index(Request $request): Response
    {
        $initialSerial = trim((string) $request->query('serial', ''));
        $initialResult = null;
        $initialError = null;

        if ($initialSerial !== '') {
            $serial = $this->findSerial($initialSerial);
            if ($serial) {
                $initialResult = $this->formatPublicPayload($serial);
            } else {
                $initialError = "Nomor seri \"{$initialSerial}\" tidak ditemukan dalam sistem garansi kami.";
            }
        }

        return Inertia::render('warranty-check', [
            'initialSerial' => $initialSerial,
            'initialResult' => $initialResult,
            'initialError' => $initialError,
        ]);
    }

    public function lookup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|string|max:100',
        ]);

        $query = trim($validated['serial_number']);
        $serial = $this->findSerial($query);

        if (! $serial) {
            return response()->json([
                'success' => false,
                'message' => "Nomor seri \"{$query}\" tidak ditemukan. Pastikan nomor seri sesuai dengan yang tertera pada produk atau struk pembelian.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatPublicPayload($serial),
        ]);
    }

    public function printLabel(Request $request)
    {
        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0)
            ->values();

        $serialCode = trim((string) $request->query('serial', ''));
        $type = $request->query('type') === 'qrcode' ? 'qrcode' : 'code128';

        $query = ProductSerial::query()->orderBy('id');
        if ($ids->isNotEmpty()) {
            $query->whereIn('id', $ids);
        } elseif ($serialCode !== '') {
            $query->whereRaw('UPPER(serial_number) = ?', [strtoupper($serialCode)]);
        } else {
            $query->latest('id')->limit(1);
        }

        $serials = $query->get();
        abort_if($serials->isEmpty(), 404, 'Data serial tidak ditemukan.');

        return view('admin.product-serials.print-label', [
            'serials' => $serials,
            'type' => $type,
        ]);
    }

    private function findSerial(string $serialNumber): ?ProductSerial
    {
        $normalized = strtoupper(trim($serialNumber));

        return ProductSerial::query()
            ->with([
                'product:id,name,slug',
                'order:id,order_number',
                'claims' => fn ($q) => $q->latest('reported_at'),
            ])
            ->whereRaw('UPPER(serial_number) = ?', [$normalized])
            ->first();
    }

    private function formatPublicPayload(ProductSerial $serial): array
    {
        return [
            'serial_number' => $serial->serial_number,
            'product_name' => $serial->product_name,
            'product_slug' => $serial->product?->slug,
            'variant_label' => $serial->variant_label,
            'status' => $serial->status,
            'status_label' => ProductSerial::STATUSES[$serial->status] ?? $serial->status,
            'warranty_label' => $serial->warranty_label ?: 'Tidak ada',
            'warranty_status' => $serial->warranty_status,
            'is_warranty_active' => $serial->is_warranty_active,
            'remaining_days' => $serial->remaining_days,
            'warranty_started_at' => $serial->warranty_started_at?->format('d M Y'),
            'warranty_expires_at' => $serial->warranty_expires_at?->format('d M Y'),
            'order_number' => $serial->order?->order_number,
            'customer_name_masked' => $this->maskName($serial->customer_name),
            'source_label' => ProductSerial::SOURCES[$serial->source] ?? $serial->source,
            'claims' => $serial->claims->map(fn (WarrantyClaim $claim) => [
                'claim_number' => $claim->claim_number,
                'reported_at' => $claim->reported_at?->format('d M Y'),
                'completed_at' => $claim->completed_at?->format('d M Y'),
                'status' => $claim->status,
                'status_label' => WarrantyClaim::STATUSES[$claim->status] ?? $claim->status,
                'issue_description' => $claim->issue_description,
                'resolution' => $claim->resolution,
            ])->values()->all(),
        ];
    }

    private function maskName(?string $name): ?string
    {
        $trimmed = trim((string) $name);
        if ($trimmed === '') {
            return null;
        }

        $parts = preg_split('/\s+/', $trimmed) ?: [];

        return collect($parts)
            ->map(function (string $part) {
                $len = mb_strlen($part);
                if ($len <= 1) {
                    return $part . '*';
                }

                return mb_substr($part, 0, 1) . str_repeat('*', max(2, min(4, $len - 1)));
            })
            ->implode(' ');
    }
}
