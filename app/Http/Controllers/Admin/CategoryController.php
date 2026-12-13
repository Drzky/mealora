<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index(Request $request): View
    {
        $totalCategories = DB::table('categories')->count();

        $activeCategories = DB::table('categories')
            ->where('is_active', 1)
            ->count();

        $inactiveCategories = DB::table('categories')
            ->where('is_active', 0)
            ->count();

        $query = DB::table('categories')->latest();

        // Pencarian kategori
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', 1);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', 0);
            }
        }

        $categories = $query->paginate(10)->withQueryString();

        return view('mealora.admin.categories.index', compact(
            'totalCategories',
            'activeCategories',
            'inactiveCategories',
            'categories'
        ));
    }


    /**
     * Menampilkan form tambah kategori.
     */
    public function create(): View
    {
        return view('mealora.admin.categories.create');
    }


    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:categories,slug'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        // Pastikan slug unik setelah proses slugify.
        if (DB::table('categories')->where('slug', $slug)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'Slug kategori sudah digunakan. Silakan gunakan slug lain.',
                ]);
        }

        DB::table('categories')->insert([
            'name' => $validated['name'],
            'slug' => $slug,
            'icon' => $validated['icon'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }


    /**
     * Menampilkan form edit kategori.
     */
    public function edit(int $category): View
    {
        $category = DB::table('categories')
            ->where('id', $category)
            ->first();

        abort_if(!$category, 404);

        return view('mealora.admin.categories.edit', compact('category'));
    }


    /**
     * Memperbarui kategori.
     */
    public function update(Request $request, int $category): RedirectResponse
    {
        $existingCategory = DB::table('categories')
            ->where('id', $category)
            ->first();

        abort_if(!$existingCategory, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($category),
            ],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        // Periksa ulang slug setelah proses slugify.
        $slugExists = DB::table('categories')
            ->where('slug', $slug)
            ->where('id', '!=', $category)
            ->exists();

        if ($slugExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'Slug kategori sudah digunakan. Silakan gunakan slug lain.',
                ]);
        }

        DB::table('categories')
            ->where('id', $category)
            ->update([
                'name' => $validated['name'],
                'slug' => $slug,
                'icon' => $validated['icon'] ?? null,
                'is_active' => $request->boolean('is_active'),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }


    /**
     * Menghapus kategori.
     */
    public function destroy(int $category): RedirectResponse
    {
        $existingCategory = DB::table('categories')
            ->where('id', $category)
            ->first();

        abort_if(!$existingCategory, 404);

        // Produk menyimpan kategori sebagai teks pada products.category.
        // Hapus kategori tidak otomatis menghapus produk.
        DB::table('categories')
            ->where('id', $category)
            ->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
