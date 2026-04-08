<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaundryController extends Controller
{
    /**
     * Display list of laundries for klien.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $laundries = Laundry::latest()->paginate(10);
        } else {
            $laundries = Laundry::where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('laundry.index', compact('laundries'));
    }

    /**
     * Display create form.
     */
    public function create()
    {
        $clients = auth()->user()->isAdmin()
            ? User::where('role', 'klien')->get()
            : collect();

        return view('laundry.create', compact('clients'));
    }

    /**
     * Store a new laundry order.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            // Admin flow: full control including weight and price
            $rules = [
                'user_id' => ['required', 'exists:users,id'],
                'berat' => ['required', 'numeric', 'min:0.1'],
                'jenis_layanan' => ['required', 'in:cuci,gosok,cuci_gosok'],
                'catatan' => ['nullable', 'string'],
            ];
        } else {
            // Klien flow: only service, payment, delivery, and notes
            $rules = [
                'jenis_layanan' => ['required', 'in:cuci,gosok,cuci_gosok'],
                'metode_pembayaran' => ['required', 'in:transfer,tunai'],
                'antar_jemput' => ['required', 'in:antar,jemput,ambil_sendiri'],
                'bukti_pembayaran' => ['nullable', 'mimes:jpeg,png,jpg,gif', 'image', 'max:2048'],
                'tanggal_jemput' => ['nullable', 'date', 'after:today'],
                'jam_jemput' => ['nullable', 'date_format:H:i'],
                'catatan' => ['nullable', 'string'],
            ];
        }

        $validated = $request->validate($rules);

        if (! $user->isAdmin()) {
            $validated['user_id'] = $user->id;

            // Handle file upload for bukti pembayaran
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                $filename = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('bukti_pembayaran', $filename, 'public');
                $validated['bukti_pembayaran'] = $path;
            }
        }

        $validated['tanggal_order'] = now();

        Laundry::create($validated);

        return redirect($user->isAdmin() ? '/admin/laundry' : '/laundry')
            ->with('success', 'Order laundry berhasil dibuat!');
    }

    /**
     * Display laundry details.
     */
    public function show(Laundry $laundry)
    {
        $this->authorize('view', $laundry);

        return view('laundry.show', compact('laundry'));
    }

    /**
     * Display edit form for admin.
     */
    public function edit(Laundry $laundry)
    {
        $clients = User::where('role', 'klien')->get();

        return view('laundry.edit', compact('laundry', 'clients'));
    }

    /**
     * Update laundry order.
     */
    public function update(Request $request, Laundry $laundry)
    {
        $validated = $request->validate([
            'berat' => ['required', 'numeric', 'min:0.1'],
            'jenis_layanan' => ['required', 'in:cuci,gosok,cuci_gosok'],
            'status' => ['required', 'in:menunggu,proses,selesai,diambil'],
            'catatan' => ['nullable', 'string'],
            'metode_pembayaran' => ['nullable', 'in:transfer,tunai'],
            'antar_jemput' => ['nullable', 'in:antar,jemput,ambil_sendiri'],
            'tanggal_jemput' => ['nullable', 'date', 'after:today'],
            'jam_jemput' => ['nullable', 'date_format:H:i'],
            'bukti_pembayaran' => ['nullable', 'mimes:jpeg,png,jpg,gif', 'image', 'max:2048'],
        ]);

        $validated['harga'] = $this->calculateHarga($validated['jenis_layanan'], $validated['berat']);

        if ($request->status === 'selesai' && $laundry->status !== 'selesai') {
            $validated['tanggal_selesai'] = now();
        }

        // Handle file upload for bukti pembayaran
        if ($request->hasFile('bukti_pembayaran')) {
            // Delete old file if exists
            if ($laundry->bukti_pembayaran && Storage::disk('public')->exists($laundry->bukti_pembayaran)) {
                Storage::disk('public')->delete($laundry->bukti_pembayaran);
            }

            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . $laundry->user_id . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('bukti_pembayaran', $filename, 'public');
            $validated['bukti_pembayaran'] = $path;
        }

        $laundry->update($validated);

        return redirect('/admin/laundry/' . $laundry->id)->with('success', 'Order berhasil diperbarui!');
    }

    /**
     * Calculate price based on service type and weight.
     */
    protected function calculateHarga(string $jenisLayanan, float $berat): float
    {
        $tarifPerKg = match ($jenisLayanan) {
            'cuci', 'gosok' => 3000,
            'cuci_gosok' => 5000,
            default => 0,
        };

        return round($tarifPerKg * $berat, 2);
    }

    /**
     * Update status for admin only.
     */
    public function updateStatus(Request $request, Laundry $laundry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,proses,selesai,diambil'],
        ]);

        if ($request->status === 'selesai' && $laundry->status !== 'selesai') {
            $validated['tanggal_selesai'] = now();
        }

        $laundry->update($validated);

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    /**
     * Delete laundry order.
     */
    public function destroy(Laundry $laundry)
    {
        $laundry->delete();

        return redirect('/admin/laundry')->with('success', 'Order berhasil dihapus!');
    }
}
