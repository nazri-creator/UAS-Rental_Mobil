<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $mobil = Mobil::where('merk', 'like', '%'.$request->cari.'%')->paginate(5)->withQueryString();

        return view('mobil.index', compact('mobil'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        Mobil::create($this->validasi($request));

        return redirect()->route('mobil.index')->with('success', 'Mobil Berhasil Di Simpan');
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);

        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, $id)
    {
        Mobil::findOrFail($id)->update($this->validasi($request, $id));

        return redirect()->route('mobil.index')->with('success', 'Mobil Berhasil Di Update');
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);
        if ($mobil->rental()->exists()) {
            return back()->with('error', 'Mobil sudah punya transaksi');
        }
        $mobil->delete();

        return back()->with('success', 'Mobil Berhasil Di Hapus');
    }

    private function validasi(Request $request, $id = null)
    {
        return $request->validate([
            'kode_mobil' => 'required|max:20|unique:mobil,kode_mobil,'.$id,
            'merk' => 'required|max:100',
            'model' => 'required|max:100',
            'tahun' => 'required|integer|between:1901,2155',
            'no_polisi' => 'required|max:15|unique:mobil,no_polisi,'.$id,
            'harga_sewa_harian' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,disewa',
            'keterangan' => 'nullable|max:255',
        ]);
    }
}
