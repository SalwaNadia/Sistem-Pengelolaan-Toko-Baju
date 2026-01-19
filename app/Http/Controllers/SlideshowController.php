<?php

namespace App\Http\Controllers;

use App\Models\Slideshow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideshowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $itemslideshow = Slideshow::paginate(10);

        $data = [
            'title' => 'Dashboard Slideshow',
            'itemslideshow' => $itemslideshow,
        ];

        return view('slideshow.index', $data)
            ->with('no', ($request->input('page', 1) - 1) * 10);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'image' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // ambil data user yang login
        $itemuser = $request->user();

        // masukkan data request
        $inputan = $request->all();
        $inputan['user_id'] = $itemuser->id;

        // upload foto
        $fileupload = $request->file('image');
        $folder = 'assets/images';
        $itemgambar = (new ImageController)->upload($fileupload, $itemuser, $folder);

        $inputan['foto'] = $itemgambar->url;

        Slideshow::create($inputan);

        return back()->with('success', 'Foto berhasil diupload');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $itemslideshow = Slideshow::findOrFail($id);

        // hapus foto jika ada
        if ($itemslideshow->foto != null) {
            Storage::delete($itemslideshow->foto);
        }

        if ($itemslideshow->delete()) {
            return back()->with('success', 'Data berhasil dihapus');
        }

        return back()->with('error', 'Data gagal dihapus');
    }
}
