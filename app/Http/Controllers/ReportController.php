<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function laporanDonasiPdf(): Response
    {
        $data = Donasi::latest('tanggal')->get();
        $pdf = Pdf::loadView('reports.laporan-donasi-pdf', compact('data'))->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Donasi_PawCare.pdf');
    }

    public function laporanPemasukanPdf(): Response
    {
        $data = Donasi::where('kategori', 'Pemasukan')->latest('tanggal')->get();
        $pdf = Pdf::loadView('reports.laporan-pemasukan-pdf', compact('data'))->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Donasi_Pemasukan_PawCare.pdf');
    }

    public function laporanDonasiExcel(): StreamedResponse
    {
        $data = Donasi::latest('tanggal')->get();

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Donasi', 'Nama Donatur', 'Kategori', 'Nominal', 'Metode', 'Tanggal', 'Status']);
            foreach ($data as $row) {
                fputcsv($handle, [
                    $row->kode_donasi,
                    $row->nama_donatur,
                    $row->kategori,
                    number_format((float) $row->nominal, 0, ',', '.'),
                    $row->metode_pembayaran ?? '-',
                    $row->tanggal->format('Y-m-d'),
                    $row->status_konfirmasi,
                ]);
            }
            fclose($handle);
        }, 'Laporan_Donasi_PawCare.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
