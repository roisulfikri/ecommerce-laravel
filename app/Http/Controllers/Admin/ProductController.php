<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $users = User::count();

            confirmDelete('Hapus Data!', 'Apakah anda yakin ingin menghapus data ini?');
            return view('pages.admin.product.index', compact('products', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $imageName = "Tidak Ada Gambar";
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('images/', $imageName);
            }
            $product = Product::create([
                'name' => $request->name,
                'price' => $request->price,
                'category' => $request->category,
                'description' => $request->description,
                'image' => $imageName,
                ]);
                if ($product) {
                    Alert::success('Berhasil!', 'Produk berhasil ditambahkan!');
                    return redirect()->route('admin.product.index');
                    } else {
                    Alert::error('Gagal!', 'Produk gagal ditambahkan!');
                    return redirect()->back()->withInput();
                    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('pages.admin.product.detail', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('pages.admin.product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
if ($request->hasFile('image')) {
$oldPath = public_path('images/' . $product->image);
if (File::exists($oldPath)) {
File::delete($oldPath);
}
$image = $request->file('image');
$imageName = time() . '.' . $image->getClientOriginalExtension();
$image->move('images/', $imageName);
} else {
$imageName = $product->image;
}
$product->update([
    'name' => $request->name,
    'price' => $request->price,
    'category' => $request->category,
    'description' => $request->description,
    'image' => $imageName,
    ]);
    if ($product) {
    Alert::success('Berhasil!', 'Produk berhasil diperbarui!');
    return redirect()->route('admin.product.index');
    } else {
    Alert::error('Gagal!', 'Produk gagal diperbarui!');
    return redirect()->back();
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
$oldPath = public_path('images/' . $product->image);
if (File::exists($oldPath)) {
File::delete($oldPath);
}
$product->delete();
if ($product) {
Alert::success('Berhasil!', 'Produk berhasil dihapus!');
return redirect()->back();
} else {
Alert::error('Gagal!', 'Produk gagal dihapus!');
return redirect()->back();
}
    }
}