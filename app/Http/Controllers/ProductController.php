<?php

namespace App\Http\Controllers;

use App\Models\Product;

use App\Http\Controllers\Controller;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\HttpCache\Store;

use function Termwind\renderUsing;

class ProductController extends Controller
{
    //
    /** 
     * index
     * @return void
     */

    public function index(): View
    {
        //mendapatkan semua product
        //dimasukin use App\Mddels\Product. ini memasukkan dari folder app yang berisi database yang bisa diisi
        //dan menampilkan minimal 10 product dalam 1 halaman
        $products =  Product::latest()->paginate(10);

        //render menampilkan product. Yang digunakan adalah nama folder.function
        return view('products.index', compact('products'));
    }

    /**
     * create
     * 
     * @return view
     * 
     */

    public function create(): View
    {
        return view("products.create");
    }

    /**
     * store
     * @param mixed $request
     * @return  RedirectResponse
     */

    public function store(Request $request): RedirectResponse
    {
        // digunakan untuk mengisi form 
        $request->validate([
            'image' => "required|image|mimes:jpeg,jpg,png|max:2048",
            'title' => "required|min:5",
            'description' => "required|min:10",
            'price' => 'required|numeric',
            'stock' => "required|numeric"
        ]);

        //upload image
        $image = $request->file('image');
        // hashname agar tidak terduplkasi
        $image->storeAs('products', $image->hashName());

        //create product
        Product::create([
            'image' => $image->hashName(),
            'title' => $request->title,
            'description' => $request->description,
            'price' =>  $request->price,
            'stock' => $request->stock
        ]);

        return redirect()->route('products.index')->with(['success' => "Data berhasil disimpan"]);

        /** 
         * show
         * 
         * @param mixed $id
         * @return view
         * 
         */
    }

    // detail barang
    public function show(string $id): View
    {
        //mendapatkan data dengan ID
        $products = Product::findOrFail($id);

        //render product
        //nama folder disamakan jika views products maka products
        return view('products.show', compact('products'));
    }


    // EDIT
    public function edit(string $id): View
    {
        //mendapatkan data dengan id
        $products = Product::findOrFail($id);

        return view('products.edit', compact('products'));
    }

    /**
     * update
     * 
     * @param mixed $request
     * @param mixed $id
     * @return RedirectResponse
     */

    public function update(Request $request, $id): RedirectResponse
    {
        //memvalidasi form
        $request->validate([
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'price' => "required|numeric",
            'stock' => "required|numeric",
        ]);

        //get product by id
        $product = Product::findOrFail($id);

        //cek apakah gambar sudah di upload
        if ($request->hasFile('image')) {

            //menghapus file yang diganti
            Storage::delete('products/' . $product->image);

            //upload gambar baru
            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());

            //update data product dengan gambar baru, sehingga yang lain hanya menggunakan request dari data yang sebelumnya
            $product->update([
                'image' => $image->hashName(),
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);
        } else {
            $product->update([
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);
        }

        // khusus untuk nambah data dan edit data menggunakan kode di bawah
        return redirect()->route('products.index')->with(['success' => 'data berhasil diubah!!!']);

        // DELETE
        /**
         * destroy
         * @param mixed $id
         * @return RedirectResponse
         */
    }
    public function destroy($id)
    {
        $products = Product::findOrFail($id);

        //delete image
        Storage::delete('products/' . $products->image);

        //delete product
        $products->delete();

        //back to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
