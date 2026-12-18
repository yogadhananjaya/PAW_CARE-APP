<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\AuthService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
        private AuthService $auth
    ) {
    }

    public function index(): View
    {
        $query = Pembayaran::with('pengadopsi')->latest('id_pembayaran');
        if ($this->auth->role() === 'Pengadopsi' && $adopter = $this->auth->adopter()) {
            $query->where('id_pengadopsi', $adopter->id_pengadopsi);
        }

        $payments = $query->get();

        return view('pembayaran.index', compact('payments'));
    }

    public function show(Pembayaran $pembayaran): View
    {
        return view('pembayaran.show', compact('pembayaran'));
    }

    public function simulateCallback(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Success,Failed'],
        ]);

        $this->paymentService->settlePayment($pembayaran, $validated['status']);

        $message = $validated['status'] === 'Success'
            ? 'Pembayaran berhasil dikonfirmasi.'
            : 'Pembayaran ditandai gagal.';

        return redirect()->route('pembayaran.show', $pembayaran)->with('success', $message);
    }
}
