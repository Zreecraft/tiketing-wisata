<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\Wahana;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Dashboard admin - statistik & chart.
     */
    public function dashboard()
    {
        $today = Carbon::today();

        // Widget statistik hari ini
        $todayRevenue = Transaction::whereDate('created_at', $today)->sum('total_price');
        $todayVisitors = Ticket::where('status', 'Sudah Digunakan')
            ->whereDate('scanned_at', $today)
            ->count();
        $todayTicketsSold = Transaction::whereDate('created_at', $today)->sum('quantity');

        // Total kuota semua wahana vs tiket terjual hari ini
        $totalQuota = Wahana::where('is_active', true)->sum('quota');
        $ticketsSoldToday = Transaction::where('visit_date', $today)->sum('quantity');
        $remainingQuota = max(0, $totalQuota - $ticketsSoldToday);

        // Data chart penjualan 7 hari terakhir
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklyData[] = [
                'label' => $date->translatedFormat('D, d M'),
                'revenue' => (float) Transaction::whereDate('created_at', $date)->sum('total_price'),
                'tickets' => (int) Transaction::whereDate('created_at', $date)->sum('quantity'),
            ];
        }

        // Data chart penjualan 6 bulan terakhir
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::today()->subMonths($i);
            $monthlyData[] = [
                'label' => $date->translatedFormat('M Y'),
                'revenue' => (float) Transaction::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('total_price'),
                'tickets' => (int) Transaction::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('quantity'),
            ];
        }

        return view('admin.dashboard', compact(
            'todayRevenue',
            'todayVisitors',
            'todayTicketsSold',
            'remainingQuota',
            'totalQuota',
            'weeklyData',
            'monthlyData'
        ));
    }

    /**
     * Halaman scanner QR Code.
     */
    public function scanner()
    {
        return view('admin.scanner');
    }

    /**
     * Validasi tiket via AJAX (dari scan QR Code).
     */
    public function validateTicket(Request $request): JsonResponse
    {
        $request->validate([
            'ticket_code' => 'required|string',
        ]);

        $ticketCode = trim($request->ticket_code);

        $ticket = Ticket::with('transaction.wahana')->where('ticket_code', $ticketCode)->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'title' => 'Tiket Tidak Ditemukan!',
                'message' => "Kode tiket \"{$ticketCode}\" tidak terdaftar dalam sistem.",
                'icon' => 'x-circle',
            ], 404);
        }

        if ($ticket->isUsed()) {
            return response()->json([
                'status' => 'warning',
                'title' => 'Tiket Sudah Dipakai!',
                'message' => "Tiket ini sudah digunakan pada " . $ticket->scanned_at->format('d/m/Y H:i:s') . ".",
                'icon' => 'alert-triangle',
                'ticket' => [
                    'code' => $ticket->ticket_code,
                    'buyer' => $ticket->transaction->buyer_name,
                    'wahana' => $ticket->transaction->wahana->name,
                    'scanned_at' => $ticket->scanned_at->format('d/m/Y H:i:s'),
                ],
            ], 409);
        }

        // Cek apakah tanggal kunjungan sesuai hari ini
        $visitDate = $ticket->transaction->visit_date;
        $isToday = $visitDate->isToday();

        // Validasi berhasil - tandai sebagai sudah digunakan
        $ticket->markAsUsed();

        return response()->json([
            'status' => 'success',
            'title' => 'Tiket Valid! ✓',
            'message' => 'Selamat datang! Tiket berhasil divalidasi.',
            'icon' => 'check-circle',
            'ticket' => [
                'code' => $ticket->ticket_code,
                'buyer' => $ticket->transaction->buyer_name,
                'wahana' => $ticket->transaction->wahana->name,
                'visit_date' => $visitDate->format('d/m/Y'),
                'is_today' => $isToday,
                'scanned_at' => now()->format('d/m/Y H:i:s'),
            ],
        ]);
    }

    /**
     * Daftar semua transaksi.
     */
    public function transactions(Request $request)
    {
        $query = Transaction::with(['wahana', 'tickets'])->latest();

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhere('buyer_name', 'like', "%{$search}%")
                  ->orWhere('buyer_email', 'like', "%{$search}%")
                  ->orWhere('buyer_phone', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('admin.transactions', compact('transactions'));
    }

    /**
     * Cetak tiket via thermal printer.
     */
    public function printTicket(int $id)
    {
        $transaction = Transaction::with(['wahana', 'tickets'])->findOrFail($id);

        try {
            // Coba gunakan thermal printer via WindowsPrintConnector
            $printerName = env('THERMAL_PRINTER_NAME', 'ThermalPrinter');

            // Cek apakah library escpos tersedia
            if (!class_exists(\Mike42\Escpos\Printer::class)) {
                throw new \Exception('Library mike42/escpos-php belum terinstall.');
            }

            $connector = new \Mike42\Escpos\PrintConnectors\WindowsPrintConnector($printerName);
            $printer = new \Mike42\Escpos\Printer($connector);

            // Header struk
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->setTextSize(1, 1);
            $printer->text("WISATA NUSANTARA\n");
            $printer->text("--------------------------------\n");

            // Info transaksi
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_LEFT);
            $printer->text("KODE   : {$transaction->transaction_code}\n");
            $printer->text("NAMA   : {$transaction->buyer_name}\n");
            $printer->text("WAHANA : {$transaction->wahana->name}\n");
            $printer->text("TGL    : {$transaction->visit_date->format('d/m/Y')}\n");
            $printer->text("TIKET  : {$transaction->quantity} Qty\n");
            $printer->text("--------------------------------\n");

            // Daftar tiket (hanya kode saja)
            foreach ($transaction->tickets as $ticket) {
                $printer->text(" - {$ticket->ticket_code}\n");
            }
            $printer->text("--------------------------------\n");
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->text("Tunjukkan struk ini di gerbang\n");
            $printer->text(now()->format('d/m/y H:i') . " WIB\n");

            $printer->cut();
            $printer->close();

            return response()->json([
                'status' => 'success',
                'message' => 'Tiket berhasil dicetak ke printer thermal!',
            ]);

        } catch (\Exception $e) {
            // Simulasi cetak - log output ke file
            Log::channel('single')->info('=== STRUK KECIL WISATA ===');
            Log::channel('single')->info("KODE: {$transaction->transaction_code}");
            Log::channel('single')->info("NAMA: {$transaction->buyer_name}");
            Log::channel('single')->info("WAHANA: {$transaction->wahana->name}");
            Log::channel('single')->info("TGL: {$transaction->visit_date->format('d/m/Y')}");
            Log::channel('single')->info("TIKET: {$transaction->quantity} Qty");
            foreach ($transaction->tickets as $ticket) {
                Log::channel('single')->info(" - {$ticket->ticket_code}");
            }
            Log::channel('single')->info('===========================');

            return response()->json([
                'status' => 'warning',
                'message' => "Printer tidak terhubung ({$e->getMessage()}). Output struk telah disimpan ke log. Periksa file storage/logs/laravel.log.",
            ]);
        }
    }
}
