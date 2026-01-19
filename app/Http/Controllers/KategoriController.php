<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Kategori;
use App\Models\Image;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $itemkategori = Kategori::orderBy('created_at', 'desc')->paginate(20);

        return view('kategori.index', [
            'title' => 'Kategori Produk',
            'itemkategori' => $itemkategori,
            'no' => ($request->input('page', 1) - 1) * 20
        ]);
    }

    public function create()
    {
        return view('kategori.create', [
            'title' => 'Form Kategori'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kategori' => 'required|unique:kategoris',
            'nama_kategori' => 'required',
            'slug_kategori' => 'required',
            'deskripsi_kategori' => 'required',
        ]);

        Kategori::create([
            'kode_kategori' => $request->kode_kategori,
            'nama_kategori' => $request->nama_kategori,
            'slug_kategori' => Str::slug($request->slug_kategori),
            'deskripsi_kategori' => $request->deskripsi_kategori,
            'status' => 'publish',
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Data kategori berhasil disimpan');
    }

    public function edit($id)
    {
        return view('kategori.edit', [
            'title' => 'Form Edit Kategori',
            'itemkategori' => Kategori::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'slug_kategori' => 'required',
            'deskripsi_kategori' => 'required',
        ]);

        $itemkategori = Kategori::findOrFail($id);
        $slug = Str::slug($request->slug_kategori);

        $cekSlug = Kategori::where('id', '!=', $id)
            ->where('slug_kategori', $slug)
            ->exists();

        if ($cekSlug) {
            return back()->with('error', 'Slug sudah digunakan');
        }

        $itemkategori->update([
            'nama_kategori' => $request->nama_kategori,
            'slug_kategori' => $slug,
            'deskripsi_kategori' => $request->deskripsi_kategori,
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Data kategori berhasil diperbarui');
    }

    /**
     * DESTROY AMAN (INI YANG FIX ERROR KAMU)
     */
    public function destroy($id)
    {
        $itemkategori = Kategori::findOrFail($id);

        // CEK PRODUK (WAJIB)
        if ($itemkategori->produks()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih memiliki produk.'
            );
        }

        $itemkategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }

    /**
     * Upload image kategori
     */
    public function uploadimage(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        $user = $request->user();

        $itemkategori = Kategori::where('user_id', $user->id)
            ->where('id', $request->kategori_id)
            ->firstOrFail();

        $image = $this->upload($request->file('image'), $user);

        $itemkategori->update([
            'foto' => $image->url
        ]);

        return back()->with('success', 'Foto berhasil diupload');
    }

    public function deleteimage(Request $request, $id): RedirectResponse
    {
        $itemkategori = Kategori::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        if ($itemkategori->foto) {
            $itemgambar = Image::where('url', $itemkategori->foto)->first();

            if ($itemgambar) {
                if (Storage::disk('public')->exists($itemgambar->url)) {
                    Storage::disk('public')->delete($itemgambar->url);
                }
                $itemgambar->delete();
            }

            $itemkategori->update(['foto' => null]);
        }

        return back()->with('success', 'Foto berhasil dihapus');
    }

    private function upload($file, $user): Image
    {
        $filename = Str::uuid() . '.' . $file->extension();
        $path = $file->storeAs('images', $filename, 'public');

        return Image::create([
            'url' => $path,
            'original_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'user_id' => $user->id,
        ]);
    }
}
