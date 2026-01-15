<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewaan;
use App\Models\Sepeda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaan = Penyewaan::where('user_id', Auth::id())
            ->where('status', 'sewa')
            ->with(['sepeda.jenisSepeda'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('penyewaan.index', compact('penyewaan'));
    }

    public function create()
    {
        $sepeda = Sepeda::where('status', 'tersedia')->where('stok', '>', 0)->with('jenisSepeda')->get();
        return view('penyewaan.create', compact('sepeda'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sepeda_id' => 'required|exists:sepeda,id',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'jam_sewa' => 'required',
            'durasi_jam' => 'required|integer|min:1|max:24',
        ]);

        return DB::transaction(function () use ($request) {
            $sepeda = Sepeda::where('id', $request->sepeda_id)->lockForUpdate()->firstOrFail();

            // Check if bike is available
            if ($sepeda->status !== 'tersedia') {
                return back()->withErrors(['sepeda_id' => 'Sepeda tidak tersedia untuk disewa.']);
            }

            // Check if stock is available
            if ($sepeda->stok <= 0) {
                return back()->withErrors(['sepeda_id' => 'Stok sepeda habis.']);
            }

            // Calculate total payment
            $totalBayar = $sepeda->jenisSepeda->tarif_per_jam * $request->durasi_jam;

            // Generate transaction code
            $kodeTransaksi = 'TRX' . date('YmdHis') . rand(100, 999);

            $penyewaan = Penyewaan::create([
                'kode_transaksi' => $kodeTransaksi,
                'sepeda_id' => $request->sepeda_id,
                'user_id' => Auth::id(),
                'tanggal_sewa' => $request->tanggal_sewa,
                'jam_sewa' => $request->jam_sewa,
                'durasi_jam' => $request->durasi_jam,
                'total_bayar' => $totalBayar,
                'payment_status' => 'pending', // Set payment status to pending until payment
            ]);

            // Decrease stock and update status if stock becomes 0
            $newStok = $sepeda->stok - 1;
            $sepeda->update([
                'stok' => $newStok,
                'status' => $newStok == 0 ? 'disewa' : 'tersedia'
            ]);

            return redirect()->route('penyewaan.payment', $penyewaan)->with('success', 'Penyewaan berhasil dibuat! Silakan lakukan pembayaran.');
        });
    }

    public function show(Penyewaan $penyewaan)
    {
        // Ensure user can only view their own rentals
        if ($penyewaan->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $penyewaan->load(['sepeda.jenisSepeda', 'user']);
        return view('penyewaan.show', compact('penyewaan'));
    }

    public function returnForm(Penyewaan $penyewaan)
    {
        // Ensure user can only return their own rentals
        if ($penyewaan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($penyewaan->status !== 'sewa') {
            return redirect()->route('penyewaan.index')->withErrors('Sepeda sudah dikembalikan.');
        }

        return view('penyewaan.return', compact('penyewaan'));
    }

    public function returnBike(Request $request, Penyewaan $penyewaan)
    {
        // Ensure user can only return their own rentals
        if ($penyewaan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($penyewaan->status !== 'sewa') {
            return redirect()->route('penyewaan.index')->withErrors('Sepeda sudah dikembalikan.');
        }

        $request->validate([
            'tanggal_kembali' => 'required|date',
            'jam_kembali' => 'required',
        ]);

        $tanggalKembali = Carbon::parse($request->tanggal_kembali . ' ' . $request->jam_kembali);
        $tanggalSewaDate = Carbon::parse($penyewaan->tanggal_sewa)->format('Y-m-d');
        $jamSewaTime = Carbon::parse($penyewaan->jam_sewa)->format('H:i:s');
        $tanggalSewa = Carbon::parse($tanggalSewaDate . ' ' . $jamSewaTime);
        $durasiAktual = $tanggalKembali->diffInHours($tanggalSewa);

        // Calculate fine if returned late
        $denda = 0;
        if ($durasiAktual > $penyewaan->durasi_jam) {
            $jamTerlambat = $durasiAktual - $penyewaan->durasi_jam;
            $denda = $jamTerlambat * $penyewaan->sepeda->jenisSepeda->tarif_per_jam * 0.5; // 50% fine per hour
        }

        // Update rental record
        $penyewaan->update([
            'tanggal_kembali' => $request->tanggal_kembali,
            'jam_kembali' => $request->jam_kembali,
            'status' => 'kembali',
            'denda' => $denda,
        ]);

        // Update bike status back to available and increase stock
        $penyewaan->sepeda->update([
            'status' => 'tersedia',
            'stok' => $penyewaan->sepeda->stok + 1
        ]);

        return redirect()->route('penyewaan.show', $penyewaan)->with('success', 'Sepeda berhasil dikembalikan!');
    }

    public function returnedIndex()
    {
        $penyewaan = Penyewaan::where('user_id', Auth::id())
            ->where('status', 'kembali')
            ->with(['sepeda.jenisSepeda'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('penyewaan.returned', compact('penyewaan'));
    }

    public function paymentForm(Penyewaan $penyewaan)
    {
        // Ensure user can only access their own payment
        if ($penyewaan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($penyewaan->payment_status !== 'pending') {
            return redirect()->route('penyewaan.show', $penyewaan)->withErrors('Pembayaran sudah diproses.');
        }

        return view('penyewaan.payment', compact('penyewaan'));
    }

    public function processPayment(Request $request, Penyewaan $penyewaan)
    {
        // Ensure user can only process their own payment
        if ($penyewaan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($penyewaan->payment_status !== 'pending') {
            return redirect()->route('penyewaan.show', $penyewaan)->withErrors('Pembayaran sudah diproses.');
        }

        $request->validate([
            'payment_method' => 'required|in:cash,transfer',
        ]);

        // Update payment status
        $penyewaan->update([
            'payment_status' => 'paid',
            'status' => 'sewa' // Set rental status to active
        ]);

        return redirect()->route('penyewaan.show', $penyewaan)->with('success', 'Pembayaran berhasil! Penyewaan Anda telah aktif.');
    }

    public function adminIndex()
    {
        $penyewaan = Penyewaan::with(['sepeda.jenisSepeda', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.penyewaan.index', compact('penyewaan'));
    }
}
