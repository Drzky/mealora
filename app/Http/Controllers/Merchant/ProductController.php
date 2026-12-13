<?php

namespace App\Http\Controllers\Merchant;


use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Membuat slug produk yang unik.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'produk';
        }

        $slug = $baseSlug;
        $number = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId !== null, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $number++;
        }

        return $slug;
    }

    /**
     * Mendapatkan data merchant yang sedang login.
     */
    private function getMerchant()
    {
        $merchant = auth()->user()->merchant;

        abort_unless($merchant, 403, 'Data toko tidak ditemukan.');

        return $merchant;
    }

    /**
     * Memastikan produk milik merchant yang sedang login.
     */
    private function checkOwnership(Product $product, $merchant): void
    {
        abort_unless(
            (int) $product->merchant_id === (int) $merchant->id,
            403,
            'Kamu tidak memiliki akses ke produk ini.'
        );
    }

    /**
     * Menampilkan daftar produk.
     */
    public function index(Request $request): View
    {
        $merchant = $this->getMerchant();

        $query = Product::where('merchant_id', $merchant->id)
            ->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $categories = Product::where('merchant_id', $merchant->id)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Menghitung total seluruh produk.
        $totalProducts = Product::where('merchant_id', $merchant->id)
            ->count();

        // Produk tersedia harus aktif dan memiliki stok lebih dari 0.
        $availableProducts = Product::where('merchant_id', $merchant->id)
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->count();

        // Menghitung produk yang stoknya habis.
        $outOfStock = Product::where('merchant_id', $merchant->id)
            ->where('stock', '<=', 0)
            ->count();

        $products = $query->paginate(8)->withQueryString();

        return view('mealora.merchant.products.index', compact(
            'merchant',
            'products',
            'categories',
            'totalProducts',
            'availableProducts',
            'outOfStock'
        ));
    }

    /**
     * Form tambah produk.
     */
    public function create(): View
    {
        $merchant = $this->getMerchant();

        return view('mealora.merchant.products.create', compact('merchant'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $merchant = $this->getMerchant();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'is_available' => ['nullable', 'boolean'],
            'is_eco_food' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        Product::create([
            'merchant_id' => $merchant->id,
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'category' => $validated['category'],
            'merchant_name' => $merchant->store_name,
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available'),
            'is_eco_food' => $request->boolean('is_eco_food'),
        ]);

        return redirect()
            ->route('merchant.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Form edit produk.
     */
    public function edit(Product $product): View
    {
        $merchant = $this->getMerchant();

        $this->checkOwnership($product, $merchant);

        return view('mealora.merchant.products.edit', compact(
            'merchant',
            'product'
        ));
    }

    /**
     * Memperbarui produk yang sudah ada.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $merchant = $this->getMerchant();

        $this->checkOwnership($product, $merchant);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'is_available' => ['nullable', 'boolean'],
            'is_eco_food' => ['nullable', 'boolean'],
        ]);

        // Pertahankan foto lama jika tidak ada foto baru.
        $imagePath = $product->image;

        // Jika ada foto baru, simpan foto tersebut.
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')
                ->store('products', 'public');

            if ($newImagePath) {
                // Hapus foto lama jika merupakan foto upload.
                if (
                    $product->image &&
                    str_starts_with($product->image, 'products/')
                ) {
                    Storage::disk('public')->delete($product->image);
                }

                $imagePath = $newImagePath;
            }
        }

        // Gunakan slug lama jika nama tidak berubah.
        $slug = $product->name === $validated['name']
            ? $product->slug
            : $this->generateUniqueSlug(
                $validated['name'],
                $product->id
            );

        // UPDATE produk lama, bukan membuat produk baru.
        $product->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'category' => $validated['category'],
            'merchant_name' => $merchant->store_name,
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available'),
            'is_eco_food' => $request->boolean('is_eco_food'),
        ]);

        return redirect()
            ->route('merchant.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $merchant = $this->getMerchant();

        $this->checkOwnership($product, $merchant);

        // Hapus foto upload, tetapi jangan hapus foto bawaan.
        if (
            $product->image &&
            str_starts_with($product->image, 'products/')
        ) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('merchant.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}