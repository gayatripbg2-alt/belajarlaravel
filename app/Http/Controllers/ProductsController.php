<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Suppliers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|integer',
            'name'        => 'required|string|max:255',
            'images'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'discount'    => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $filename = null;
        if ($request->hasFile('images')) {
            $images = $request->file('images');
            $directory = 'images/';
            $filename = Str::random(10) . '.' . $images->getClientOriginalExtension();
            Storage::putFileAs($directory, $images, $filename);
        }

        Products::create([
            'supplier_id' => $request->supplier_id,
            'name'        => $request->name,
            'images'      => $filename,
            'stock'       => $request->stock,
            'unit'        => $request->unit,
            'price'       => $request->price,
            'discount'    => $request->discount,
            'description' => $request->description,
        ]);

        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = Products::findOrFail($id);
        return view('products.show', compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products = Products::findOrFail($id);
        return view('products.edit', compact('products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'supplier_id' => 'required|integer',
            'name'        => 'required|string|max:255',
            'images'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'discount'    => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $products = Products::findOrFail($id);
        $filename = $products->images;

        if ($request->hasFile('images')) {
            $images = $request->file('images');
            $directory = 'images/';
            $filename = Str::random(10) . '.' . $images->getClientOriginalExtension();
            Storage::putFileAs($directory, $images, $filename);
        }

        $products->update([
            'supplier_id' => $request->supplier_id,
            'name'        => $request->name,
            'images'      => $filename,
            'stock'       => $request->stock,
            'unit'        => $request->unit,
            'price'       => $request->price,
            'discount'    => $request->discount,
            'description' => $request->description,
        ]);

        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Products::destroy($id);
        return redirect()->route('products.index');
    }
}
