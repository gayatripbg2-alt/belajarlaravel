<?php

namespace App\Http\Controllers; 

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobil = Mobil::all();
        return view('mobil.index',compact('mobil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'merek' => 'required|string|max:16',
            'tipe' => 'required|string|max:32',
            'warna' => 'required|string|max:16',
            'jumlah_roda' => 'required|integer',
            'nomor_mesin' => 'required|string|max:64',
            'gambar' => 'nullable|string|max:255',
        ]);

        $mobil = Mobil::create($data);
        return response()->json($mobil, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mobil = Mobil::findOrFail($id);
        return response()->json($mobil);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('mobil.edit', compact('mobil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mobil = Mobil::findOrFail($id);
        $mobil->update($request->all());
        return response()->json($mobil);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mobil = Mobil::findOrFail($id);
        $mobil->delete();
        return response()->json(null,204);

    }
}
