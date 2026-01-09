<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontrakSewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kontrak-sewa.index');

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('kontrak_sewa.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id' => 'required|exists:penyewa,id',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        KontrakSewa::create($request->all());

        Kamar::where('id', $request->kamar_id)->update(['status' => 'terisi']);
        return redirect()->route('kontrak_sewa.index')->with('success', 'Kontrak sewa berhasil dibuat.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('kontrak_sewa.show');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('kontrak_sewa.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return view('kontrak_sewa.edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return redirect()->route('kontrak_sewa.index')->with('success', 'Kontrak sewa berhasil dihapus.');

    }
}
