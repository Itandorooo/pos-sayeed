<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin menghapus data ini?');
        return view('product.index', compact('products'));
    }
    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'nama_product'     => 'required|unique:products,nama_product,' . $id,
            'harga_jual'       => 'required|numeric|min:0',
            'harga_beli_pokok' => 'required|numeric|min:0',
            'kategori_id'      => 'required|exists:kategoris,id',
            'stok'             => 'required|numeric|min:0',
            'stok_minimal'     => 'required|numeric|min:0',
            'photo'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ],            [
            'nama_product.required' => 'Nama product wajib diisi',
            'nama_product.unique' => 'Nama product sudah ada',
            'harga_jual.required' => 'Harga jual wajib diisi',
            'harga_jual.numeric' => 'Harga jual harus berupa angka',
            'harga_jual.min' => 'Harga jual minimal 0',
            'harga_beli_pokok.required' => 'Harga beli pokok wajib diisi',
            'harga_beli_pokok.numeric' => 'Harga beli pokok harus berupa angka',
            'harga_beli_pokok.min' => 'Harga beli pokok minimal 0',
            'kategori_id.required' => 'Kategori wajib diisi',
            'kategori_id.exists' => 'Kategori tidak valid',
            'stok.required' => 'Stok wajib diisi',
            'stok.numeric' => 'Stok harus berupa angka',
            'photo.image' => 'Foto harus berupa gambar',
            'photo.mimes' => 'Format foto harus jpg, jpeg, png, atau webp',
            'photo.max' => 'Ukuran foto maksimal 2MB',
        ]);

        $newRequest = [
            'id'               => $id,
            'nama_product'     => $request->nama_product,
            'harga_jual'       => $request->harga_jual,
            'harga_beli_pokok' => $request->harga_beli_pokok,
            'kategori_id'      => $request->kategori_id,
            'stok'             => $request->stok,
            'stok_minimal'     => $request->stok_minimal ?? 0,
            'is_active'        => $request->is_active ? true : false,
        ];

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('products', 'public');
            $newRequest['photo'] = $path;
        }

        if (!$id) {
            $newRequest['sku'] = Product::nomorSku();
        } else {
            if ($request->hasFile('photo')) {
                $existing = Product::find($id);
                if ($existing && $existing->photo) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($existing->photo);
                }
            }
        }

        Product::updateOrCreate(
            ['id' => $id],
            $newRequest

        );
        toast()->success('Data berhasil disimpan');
        return redirect()->route('master-data.product.index');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.product.index');
    }

    public function getData()
    {
        $search = request()->query('search');
        $query = Product::query();
        $product = $query->where('nama_product', 'like', '%' . $search . '%')->get();
        return response()->json($product);
    }

    public function cekStok()
    {
        $id = request()->query('id');
        $stok = Product::find($id)->stok;
        return response()->json($stok);
    }

    public function cekHarga()
    {
        $id = request()->query('id');
        $harga = Product::find($id)->harga_jual;
        return response()->json($harga);
    }
}
