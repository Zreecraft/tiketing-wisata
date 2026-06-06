<?php

namespace App\Http\Controllers;

use App\Models\Wahana;
use App\Models\Transaction;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WisataController extends Controller
{
    /**
     * Landing page - menampilkan daftar wahana.
     */
    public function index()
    {
        $wahanas = Wahana::where('is_active', true)->get();
        return view('landing', compact('wahanas'));
    }

    /**
     * Form booking tiket untuk wahana tertentu.
     */
    public function bookingForm(Wahana $wahana)
    {
        $today = now()->format('Y-m-d');
        $remainingQuota = $wahana->remainingQuota($today);

        return view('booking', compact('wahana', 'remainingQuota'));
    }

    /**
     * Proses simpan booking tiket.
     */
    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'wahana_id' => 'required|exists:wahanas,id',
            'buyer_name' => 'required|string|max:255',
            'buyer_email' => 'required|email|max:255',
            'buyer_phone' => 'required|string|max:20',
            'visit_date' => 'required|date|after_or_equal:today',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $wahana = Wahana::findOrFail($validated['wahana_id']);
        $remainingQuota = $wahana->remainingQuota($validated['visit_date']);

        // Cek kuota
        if ($validated['quantity'] > $remainingQuota) {
            return back()->withErrors([
                'quantity' => "Kuota tidak mencukupi. Sisa kuota untuk tanggal tersebut: {$remainingQuota} tiket."
            ])->withInput();
        }

        // Kalkulasi total
        $totalPrice = $wahana->price * $validated['quantity'];

        // Buat transaksi dan tiket dalam satu database transaction
        $transaction = DB::transaction(function () use ($validated, $wahana, $totalPrice) {
            $transaction = Transaction::create([
                'transaction_code' => Transaction::generateCode(),
                'wahana_id' => $wahana->id,
                'buyer_name' => $validated['buyer_name'],
                'buyer_email' => $validated['buyer_email'],
                'buyer_phone' => $validated['buyer_phone'],
                'visit_date' => $validated['visit_date'],
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'status' => 'Success',
            ]);

            // Generate tiket sebanyak quantity
            for ($i = 0; $i < $validated['quantity']; $i++) {
                Ticket::create([
                    'transaction_id' => $transaction->id,
                    'ticket_code' => Ticket::generateCode(),
                    'status' => 'Belum Digunakan',
                ]);
            }

            return $transaction;
        });

        return redirect()->route('booking.success', $transaction->transaction_code);
    }

    /**
     * Halaman sukses booking - tampilkan ringkasan & QR Code.
     */
    public function bookingSuccess(string $code)
    {
        $transaction = Transaction::with(['wahana', 'tickets'])
            ->where('transaction_code', $code)
            ->firstOrFail();

        return view('booking_success', compact('transaction'));
    }
}
