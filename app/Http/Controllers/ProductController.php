<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $products = Product::all();
        return view('product.index' , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validatedata = request()->validate([
                "nama_produk" => "required",
                "kategori" => "required",
                "stok" => "required|integer",
                "gambar" => "image|file|mimes:jpg,jpeg,png,gif,svg",
        ]);

        if ($request->file('gambar')) {
            $validatedata['gambar'] = $request->file('gambar')->store('post-images', 'public');
        }
        Product::create($validatedata);
            return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedata = $request->validate([
        "nama_produk" => "required",
        "kategori" => "required",
        "stok" => "required|integer",
        "gambar" => "image|file|mimes:jpg,jpeg,png,gif,svg",
    ]);
    Product::where('id', $id)->update($validatedata);
    if ($request->file('gambar')) {
        $validatedata['gambar'] = $request->file('gambar')->store('post-images', 'public');
    }

    return redirect()->route('product.index')->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
$product->delete();
return redirect()->route('product.index');

    }
    
}
