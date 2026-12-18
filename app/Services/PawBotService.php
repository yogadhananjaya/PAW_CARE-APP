<?php

namespace App\Services;

use App\Models\Hewan;

class PawBotService
{
    public function reply(string $message): string
    {
        $clean = mb_strtolower(trim($message), 'UTF-8');

        $allowedKeywords = [
            'hewan', 'adopsi', 'kucing', 'anjing', 'kelinci', 'rekomendasi',
            'ras', 'jenis', 'umur', 'betina', 'jantan', 'manja', 'aktif',
            'tenang', 'lincah', 'shelter', 'hobi', 'vaksin', 'jadwal', 'syarat',
            'biaya', 'halo', 'hai', 'list', 'daftar', 'apa saja', 'tersedia',
        ];

        $isRelevant = false;
        foreach ($allowedKeywords as $kw) {
            if (mb_strpos($clean, $kw) !== false) {
                $isRelevant = true;
                break;
            }
        }

        if (! $isRelevant) {
            return 'Saya adalah PawBot, asisten rekomendasi adopsi PawCare. Coba tanyakan misalnya: "kucing betina yang tenang", "anjing aktif untuk keluarga", atau "daftar hewan tersedia".';
        }

        if (str_contains($clean, 'syarat') || str_contains($clean, 'prosedur')) {
            return 'Untuk mengadopsi di PawCare: (1) Lengkapi verifikasi KTP di menu Verifikasi, (2) Pilih hewan berstatus Tersedia di Katalog, (3) Tentukan jadwal kunjungan dan setujui kontrak adopsi digital, (4) Selesaikan tanda tangan digital serta biaya administrasi QRIS.';
        }

        $pets = Hewan::with(['jenis', 'ras'])
            ->where('status_adopsi', 'Tersedia')
            ->get();

        if ($pets->isEmpty()) {
            return 'Saat ini belum ada hewan berstatus Tersedia di katalog. Silakan cek kembali beberapa saat lagi.';
        }

        $synonyms = [
            'kucing' => ['kucing', 'cat', 'kitten'],
            'anjing' => ['anjing', 'dog', 'puppy'],
            'kelinci' => ['kelinci', 'rabbit', 'bunny'],
            'jantan' => ['jantan', 'male'],
            'betina' => ['betina', 'female'],
            'tenang' => ['tenang', 'manja', 'penurut', 'kalem', 'jinak'],
            'aktif' => ['aktif', 'lincah', 'energik', 'bermain'],
        ];

        $matched = $pets->filter(function (Hewan $pet) use ($clean, $synonyms) {
            $haystack = mb_strtolower(
                implode(' ', [
                    $pet->nama_hewan,
                    $pet->jenis->nama_jenis ?? '',
                    $pet->ras->nama_ras ?? '',
                    $pet->jenis_kelamin,
                    $pet->deskripsi ?? '',
                    $pet->hobi ?? '',
                    $pet->funfact ?? '',
                ]),
                'UTF-8'
            );

            if (mb_strpos($haystack, $clean) !== false) {
                return true;
            }

            foreach ($synonyms as $terms) {
                $askedTerm = false;
                foreach ($terms as $term) {
                    if (mb_strpos($clean, $term) !== false) {
                        $askedTerm = true;
                        break;
                    }
                }
                if ($askedTerm) {
                    foreach ($terms as $term) {
                        if (mb_strpos($haystack, $term) !== false) {
                            return true;
                        }
                    }
                }
            }

            return false;
        });

        if ($matched->isEmpty() || str_contains($clean, 'daftar') || str_contains($clean, 'apa saja') || str_contains($clean, 'tersedia')) {
            $list = $pets->take(3);
            $intro = $matched->isEmpty() && ! str_contains($clean, 'daftar')
                ? "Kriteria spesifik tersebut belum ditemukan, namun berikut hewan yang tersedia di shelter:\n"
                : "Berikut rekomendasi hewan yang siap diadopsi di PawCare:\n";
        } else {
            $list = $matched->take(3);
            $intro = "Berikut rekomendasi hewan yang sesuai dengan pencarian Anda:\n";
        }

        $lines = $list->map(function (Hewan $pet, int $idx) {
            $jenis = $pet->jenis->nama_jenis ?? '-';
            $ras = $pet->ras->nama_ras ?? '-';

            return ($idx + 1) . ". {$pet->nama_hewan} ({$jenis} - {$ras}, {$pet->jenis_kelamin}, {$pet->estimasi_umur} bulan): {$pet->deskripsi}";
        })->implode("\n");

        return $intro . $lines;
    }
}
