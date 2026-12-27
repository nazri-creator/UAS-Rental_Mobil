<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $rental = Rental::with('pelanggan', 'mobil', 'user')->latest()->paginate(5);

        return view('rental.index', compact('rental'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $mobil = Mobil::where('status', 'tersedia')->get();

        return view('rental.create', compact('pelanggan', 'mobil'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'mobil_id' => 'required|exists:mobil,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'keterangan' => 'nullable|max:255',
        ]);

        return DB::transaction(function () use ($data) {
            $mobil = Mobil::lockForUpdate()->findOrFail($data['mobil_id']);
            if ($mobil->status != 'tersedia') {
                return back()->withInput()->with('error', 'Mobil sedang disewa');
            }

            $hari = max(1, (int) Carbon::parse($data['tanggal_sewa'])->diffInDays($data['tanggal_kembali']));

            Rental::create($data + [
                'user_id' => auth()->id(),
                'total_hari' => $hari,
                'total_bayar' => $hari * $mobil->harga_sewa_harian,
                'status' => 'disewa',
            ]);
            $mobil->update(['status' => 'disewa']);

            return redirect()->route('rental.index')->with('success', 'Rental Berhasil Di Simpan');
        });
    }

    public function edit($id)
    {
        $rental = Rental::where('status', 'disewa')->findOrFail($id);
        $pelanggan = Pelanggan::all();
        $mobil = Mobil::where('status', 'tersedia')->orWhere('id', $rental->mobil_id)->get();

        return view('rental.edit', compact('rental', 'pelanggan', 'mobil'));
    }

    public function update(Request $request, $id)
    {
        $rental = Rental::where('status', 'disewa')->findOrFail($id);
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'mobil_id' => 'required|exists:mobil,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'keterangan' => 'nullable|max:255',
        ]);

        return DB::transaction(function () use ($rental, $data) {
            $mobil = Mobil::lockForUpdate()->findOrFail($data['mobil_id']);
            if ($mobil->id != $rental->mobil_id) {
                if ($mobil->status != 'tersedia') {
                    return back()->withInput()->with('error', 'Mobil sedang disewa');
                }
                $rental->mobil->update(['status' => 'tersedia']);
                $mobil->update(['status' => 'disewa']);
            }

            $hari = max(1, (int) Carbon::parse($data['tanggal_sewa'])->diffInDays($data['tanggal_kembali']));
            $rental->update($data + ['total_hari' => $hari, 'total_bayar' => $hari * $mobil->harga_sewa_harian]);

            return redirect()->route('rental.index')->with('success', 'Rental Berhasil Di Update');
        });
    }

    public function destroy($id)
    {
        $rental = Rental::findOrFail($id);
        DB::transaction(function () use ($rental) {
            if ($rental->status == 'disewa') {
                $rental->mobil->update(['status' => 'tersedia']);
            }
            $rental->delete();
        });

        return back()->with('success', 'Rental Berhasil Di Hapus');
    }

    public function selesai($id)
    {
        $rental = Rental::where('status', 'disewa')->findOrFail($id);
        DB::transaction(function () use ($rental) {
            $rental->update(['status' => 'selesai']);
            $rental->mobil->update(['status' => 'tersedia']);
        });

        return back()->with('success', 'Mobil Sudah Dikembalikan');
    }
}
