<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use App\Models\Cart;
use Illuminate\Http\Request;

class AlamatPengirimanController extends Controller
{
    // Menampilkan list alamat + sidebar cart
    public function index(Request $request)
    {
        $user = $request->user();

        // Ambil alamat pengiriman user
        $alamatPengiriman = AlamatPengiriman::where('user_id', $user->id)
            ->orderByRaw("status = 'aktif' DESC")
            ->get();

        // Ambil cart aktif user
        $cart = Cart::getActiveCart($user->id);

        return view('alamatpengiriman.index', [
            'title' => 'Alamat Pengiriman',
            'itemalamatpengiriman' => $alamatPengiriman,
            'itemcart' => $cart
        ]);
    }

    // Simpan alamat baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required',
            'no_tlp' => 'required',
            'alamat' => 'required',
            'provinsi' => 'required',
            'kota' => 'required',
            'kecamatan' => 'required',
            'kelurahan' => 'required',
            'kodepos' => 'required',
        ]);

        // Nonaktifkan semua alamat lama
        AlamatPengiriman::where('user_id', auth()->id())
            ->update(['status' => 'nonaktif']);

        // Simpan alamat baru sebagai AKTIF
        AlamatPengiriman::create([
            'user_id' => auth()->id(),
            'status' => 'aktif',
            'nama_penerima' => $request->nama_penerima,
            'no_tlp' => $request->no_tlp,
            'alamat' => $request->alamat,
            'provinsi' => $request->provinsi,
            'kota' => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'kodepos' => $request->kodepos,
        ]);

        return redirect()->route('alamatpengiriman.index')
            ->with('success', 'Alamat berhasil ditambahkan');
    }

    // Set alamat sebagai aktif
    public function update($id)
    {
        AlamatPengiriman::where('user_id', auth()->id())
            ->update(['status' => 'nonaktif']);

        $alamat = AlamatPengiriman::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $alamat->update(['status' => 'aktif']);

        return back()->with('success', 'Alamat utama berhasil diubah');
    }

    // Hapus alamat
    public function destroy($id)
    {
        $alamat = AlamatPengiriman::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($alamat->status == 'aktif') {
            return back()->with('error', 'Alamat utama tidak boleh dihapus');
        }

        $alamat->delete();

        return back()->with('success', 'Alamat berhasil dihapus');
    }
}
