<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::where('nama', 'like', '%'.$request->cari.'%')->paginate(5)->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));

        return redirect()->route('pelanggan.index')->with('success', 'Data disimpan');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        Pelanggan::findOrFail($id)->update($this->validasi($request, $id));

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil Di Update');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        if ($pelanggan->rental()->exists()) {
            return back()->with('error', 'Pelanggan sudah punya transaksi');
        }
        $pelanggan->delete();

        return back()->with('success', 'Pelanggan Berhasil Di Hapus');
    }

    private function validasi(Request $request, $id = null)
    {
        return $request->validate([
            'kode_pelanggan' => 'required|max:20|unique:pelanggan,kode_pelanggan,'.$id,
            'nama' => 'required|max:100',
            'no_hp' => 'required|max:15',
            'alamat' => 'required',
            'no_ktp' => 'required|max:20',
            'keterangan' => 'nullable|max:255',
        ]);
    }
}
