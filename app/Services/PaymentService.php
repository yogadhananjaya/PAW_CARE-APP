<?php

namespace App\Services;

use App\Models\Donasi;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function createPayment(array $data): Pembayaran
    {
        $kode = $this->codeGenerator->generate('pembayaran', 'kode_pembayaran', 'PAY', 5);
        $reference = 'PAWCARE-' . strtoupper(Str::random(10));

        return Pembayaran::create([
            'kode_pembayaran' => $kode,
            'id_pengadopsi' => $data['id_pengadopsi'] ?? null,
            'metode' => $data['metode'],
            'provider' => $data['provider'] ?? 'QRIS Simulator',
            'reference' => $reference,
            'amount' => $data['amount'],
            'status' => 'Pending',
            'metadata' => $data['metadata'] ?? [],
        ]);
    }

    public function settlePayment(Pembayaran $pembayaran, string $status): void
    {
        DB::transaction(function () use ($pembayaran, $status) {
            $pembayaran->update(['status' => $status]);

            $metadata = $pembayaran->metadata ?? [];
            if (! empty($metadata['donasi_id'])) {
                $donasi = Donasi::find($metadata['donasi_id']);
                if ($donasi) {
                    $donasi->update([
                        'status_konfirmasi' => $status === 'Success' ? 'Dikonfirmasi' : 'Ditolak',
                    ]);
                }
            }
        });
    }
}
