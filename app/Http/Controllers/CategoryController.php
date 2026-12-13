<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // READ: Menampilkan semua kategori
    public function index()
    {
        $categories = Category::all();
        // PERBAIKAN: Mengembalikan tampilan halaman index, bukan JSON
        return view('categories.index', compact('categories'));
    }

    // CREATE: Form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    // STORE: Simpan kategori baru
    public function store(Request $request)
    {
        // PERBAIKAN: Tampung hasil validasi ke dalam variabel
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        Category::create($validated);

        // PERBAIKAN: Redirect ke halaman index disertai session pesan sukses
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // READ: Menampilkan detail kategori
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        // PERBAIKAN: Mengembalikan view show
        return view('categories.show', compact('category'));
    }

    // UPDATE: Form edit kategori
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // UPDATE: Update kategori
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        $category = Category::findOrFail($id);
        $category->update($validated);

        // PERBAIKAN: Redirect kembali ke index setelah berhasil update
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // DELETE: Hapus kategori
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        // PERBAIKAN: Redirect kembali ke index setelah data dihapus
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // READ: Menampilkan semua produk
    public function index()
    {
        $products = Product::with('category')->get();
        // PERBAIKAN: Mengembalikan halaman view index
        return view('products.index', compact('products'));
    }

    // CREATE: Form tambah produk (untuk view)
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // STORE: Simpan produk baru
    public function store(Request $request)
    {
        // PERBAIKAN: Tampung hasil validasi ke dalam variabel $validated
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        // PERBAIKAN: Gunakan $validated langsung
        Product::create($validated);

        // PERBAIKAN: Redirect ke halaman index disertai pesan sukses
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // READ: Menampilkan detail produk
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        // PERBAIKAN: Mengembalikan halaman view detail
        return view('products.show', compact('product'));
    }

    // UPDATE: Form edit produk (untuk view)
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    // UPDATE: Update produk
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        // PERBAIKAN: Redirect kembali ke halaman index
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE: Hapus produk
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        // PERBAIKAN: Redirect kembali ke halaman index
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}